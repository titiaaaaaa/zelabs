<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Contrôleur OAuth Shopify – Connexion 1-Clic
 *
 * Flux :
 *   1. L'utilisateur clique "Connecter avec Shopify" dans le StoreManager
 *   2. Il est redirigé ici → redirect vers la page d'autorisation Shopify
 *   3. Le marchand approuve → Shopify rappelle /shopify/callback
 *   4. On échange le code contre un shpat_ et on sauvegarde en DB
 */
class ShopifyOAuthController extends Controller
{
    /**
     * Étape 1 : Rediriger vers la page d'autorisation Shopify
     */
    public function connect(Request $request)
    {
        $request->validate([
            'shop'      => 'required|string',
            'store_id'  => 'nullable|exists:stores,id',
            'client_id' => 'nullable|exists:clients,id',
        ]);

        // Normaliser le domaine Shopify (accepte "monshop", "monshop.myshopify.com", ou URL complète)
        $shop = trim($request->input('shop'));
        $shop = preg_replace('#^https?://#i', '', $shop);
        $shop = explode('/', $shop)[0];

        if (!str_contains($shop, '.')) {
            $shop .= '.myshopify.com';
        }

        // Générer un state anti-CSRF unique
        $state = Str::random(40);

        // Sauvegarder tout en session pour le callback
        session([
            'shopify_oauth_state'     => $state,
            'shopify_oauth_shop'      => $shop,
            'shopify_oauth_store_id'  => $request->input('store_id'),
            'shopify_oauth_client_id' => $request->input('client_id'),
        ]);

        // Construire l'URL d'autorisation Shopify
        $params = http_build_query([
            'client_id'    => config('services.shopify.client_id'),
            'scope'        => config('services.shopify.scopes'),
            'redirect_uri' => config('services.shopify.redirect_uri'),
            'state'        => $state,
        ]);

        $authUrl = "https://{$shop}/admin/oauth/authorize?{$params}";

        return redirect($authUrl);
    }

    /**
     * Étape 2 : Callback Shopify → échange du code → sauvegarde du token
     */
    public function callback(Request $request)
    {
        // Vérifier la présence des paramètres obligatoires
        if (!$request->has(['code', 'shop', 'state'])) {
            return redirect()->route('stores')
                ->with('error', 'Autorisation annulée ou paramètres manquants.');
        }

        $code  = $request->input('code');
        $shop  = $request->input('shop');
        $state = $request->input('state');

        // Vérification anti-CSRF du state
        if ($state !== session('shopify_oauth_state')) {
            Log::warning('Shopify OAuth: State mismatch', [
                'expected' => session('shopify_oauth_state'),
                'received' => $state,
            ]);

            return redirect()->route('stores')
                ->with('error', 'Erreur de sécurité (state invalide). Veuillez réessayer.');
        }

        // Vérifier que le shop correspond
        if ($shop !== session('shopify_oauth_shop')) {
            return redirect()->route('stores')
                ->with('error', 'Le domaine Shopify ne correspond pas à la demande initiale.');
        }

        // Échanger le code contre le token d'accès permanent (shpat_)
        try {
            $response = Http::post("https://{$shop}/admin/oauth/access_token", [
                'client_id'     => config('services.shopify.client_id'),
                'client_secret' => config('services.shopify.client_secret'),
                'code'          => $code,
            ]);

            if ($response->failed()) {
                Log::error('Shopify OAuth: Échec échange de token', [
                    'shop'   => $shop,
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return redirect()->route('stores')
                    ->with('error', 'Shopify a refusé l\'échange de token. Veuillez réessayer.');
            }

            $accessToken = $response->json('access_token');

            if (!$accessToken) {
                throw new \Exception('Token absent dans la réponse Shopify');
            }

            $user     = auth()->user();
            $storeId  = session('shopify_oauth_store_id');
            $clientId = session('shopify_oauth_client_id');

            if ($storeId) {
                // ── Mise à jour d'une boutique existante ──────────────────────
                $store = Store::findOrFail($storeId);

                if (!$store->canBeEditedBy($user)) {
                    return redirect()->route('stores')
                        ->with('error', 'Permission insuffisante pour modifier cette boutique.');
                }

                $store->update([
                    'shopify_shop_url'      => $shop,
                    'shopify_access_token'  => $accessToken,
                ]);

                $message = "✅ Boutique \"{$store->name}\" connectée à Shopify avec succès !";

            } else {
                // ── Création automatique de la boutique ───────────────────────
                if (!$clientId && $user->isClient()) {
                    $clientId = $user->client_id;
                }

                if (!$clientId) {
                    return redirect()->route('stores')
                        ->with('error', 'Erreur : client non identifié. Veuillez créer la boutique manuellement.');
                }

                $store = Store::create([
                    'client_id'            => $clientId,
                    'name'                 => str_replace('.myshopify.com', '', $shop),
                    'shopify_shop_url'     => $shop,
                    'shopify_access_token' => $accessToken,
                    'is_active'            => true,
                    'created_by'           => $user->isAdmin() ? $user->id : null,
                ]);

                $message = "✅ Boutique Shopify \"{$store->name}\" créée et connectée avec succès !";
            }

            // Nettoyer la session OAuth
            session()->forget([
                'shopify_oauth_state',
                'shopify_oauth_shop',
                'shopify_oauth_store_id',
                'shopify_oauth_client_id',
            ]);

            return redirect()->route('stores')->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Shopify OAuth: Exception', [
                'shop'  => $shop,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('stores')
                ->with('error', 'Erreur lors de la connexion Shopify : ' . $e->getMessage());
        }
    }
}
