# 🔐 Configuration Shopify OAuth pour ZLMS

## 📋 Vue d'ensemble

Ce document décrit la mise en place du flux OAuth 2.0 pour Shopify dans ZLMS, permettant aux clients marchands de connecter leurs boutiques Shopify sans manipuler de clés API.

---

## ✅ Fichiers Modifiés/Créés

### Configuration
- ✅ `.env` - Ajout des variables `SHOPIFY_CLIENT_ID`, `SHOPIFY_CLIENT_SECRET`, `SHOPIFY_REDIRECT_URI`
- ✅ `config/services.php` - Configuration Shopify avec scopes OAuth

### Modèles
- ✅ `app/Models/Store.php` - Ajout du cast `encrypted` pour `shopify_access_token`

### Contrôleurs
- ✅ `app/Http/Controllers/ShopifyOAuthController.php` - Nouveau contrôleur pour gérer le flux OAuth
  - `connect()` - Redirection vers Shopify
  - `callback()` - Réception et traitement du token

### Routes
- ✅ `routes/web.php` - Ajout des routes `/shopify/connect` et `/shopify/callback`

### Composants Livewire
- ✅ `app/Livewire/Stores/StoreManager.php` - Ajout des méthodes `connectShopify()` et `initiateShopifyOAuth()`

### Vues
- ✅ `resources/views/livewire/stores/store-manager.blade.php` - Ajout du bouton "Connecter Shopify" et modal OAuth

---

## 🔧 Configuration Requise

### 1. Créer une Application Shopify

1. Allez sur https://partners.shopify.com/
2. Créez une application personnalisée
3. Dans les paramètres de l'application :
   - **App URL** : `http://127.0.0.1:8000` (dev) ou votre domaine (prod)
   - **Allowed redirection URL(s)** : `http://127.0.0.1:8000/shopify/callback`
   - **Scopes API** : 
     - `read_products`
     - `read_orders`
     - `read_inventory`
     - `write_orders`

4. Récupérez votre **Client ID** (API key) et **Client Secret** (API secret key)

### 2. Configuration .env

```env
# ── Shopify OAuth ──────────────────────────────────────────────────────────
SHOPIFY_CLIENT_ID=votre_client_id_ici
SHOPIFY_CLIENT_SECRET=votre_client_secret_ici
SHOPIFY_REDIRECT_URI=http://127.0.0.1:8000/shopify/callback
```

**⚠️ Important** : En production, remplacez `http://127.0.0.1:8000` par votre domaine HTTPS.

---

## 🔄 Flux OAuth Complet

### Étape 1 : Initiation (Utilisateur)

1. L'utilisateur va sur **Boutiques** (`/stores`)
2. Clique sur **"Connecter Shopify"** pour une boutique
3. Saisit le domaine Shopify (ex: `monshop.myshopify.com`)
4. Clique sur **"Connecter"**

### Étape 2 : Redirection vers Shopify

```
GET /shopify/connect?shop=monshop.myshopify.com&store_id=5
```

Le contrôleur :
- Génère un `state` CSRF aléatoire
- Stocke en session : `state`, `shop`, `store_id`
- Redirige vers :

```
https://monshop.myshopify.com/admin/oauth/authorize?
  client_id={SHOPIFY_CLIENT_ID}&
  scope=read_products,read_orders,read_inventory,write_orders&
  redirect_uri={SHOPIFY_REDIRECT_URI}&
  state={RANDOM_STATE}
```

### Étape 3 : Autorisation Shopify

L'utilisateur est sur Shopify et voit :
- Le nom de l'application (ZLMS)
- Les permissions demandées
- Boutons : **"Installer l'application"** ou **"Annuler"**

### Étape 4 : Callback avec le code

Si l'utilisateur accepte, Shopify redirige vers :

```
GET /shopify/callback?
  code=abc123def456&
  shop=monshop.myshopify.com&
  state={RANDOM_STATE}
```

Le contrôleur :
1. ✅ Vérifie que `state` correspond à celui en session
2. ✅ Vérifie que `shop` correspond
3. 🔄 Échange le `code` contre un `access_token` :

```http
POST https://monshop.myshopify.com/admin/oauth/access_token
Content-Type: application/json

{
  "client_id": "{SHOPIFY_CLIENT_ID}",
  "client_secret": "{SHOPIFY_CLIENT_SECRET}",
  "code": "abc123def456"
}
```

Réponse de Shopify :
```json
{
  "access_token": "shpat_abc123...",
  "scope": "read_products,read_orders,read_inventory,write_orders"
}
```

4. 💾 Enregistre le token dans la base de données (chiffré automatiquement)

```php
$store->update([
    'shopify_shop_url' => 'monshop.myshopify.com',
    'shopify_access_token' => 'shpat_abc123...' // Chiffré par Eloquent
]);
```

5. ✅ Redirige vers `/stores` avec message de succès

---

## 🔒 Sécurité

### Protection CSRF

Le paramètre `state` est un token aléatoire de 40 caractères généré pour chaque tentative d'autorisation. Il est stocké en session et vérifié au callback pour empêcher les attaques CSRF.

### Chiffrement du Token

Le token `shopify_access_token` utilise le cast Eloquent `encrypted` :

```php
protected $casts = [
    'shopify_access_token' => 'encrypted',
];
```

- **Stockage** : Le token est automatiquement chiffré avant insertion en BDD
- **Lecture** : Le token est automatiquement déchiffré lors de la récupération
- **Algorithme** : AES-256-CBC via la clé `APP_KEY` du `.env`

### Permissions

Seuls les rôles `admin` et `client` peuvent :
- Accéder aux routes OAuth
- Modifier les boutiques
- Connecter Shopify

---

## 🎯 Utilisation pour les Développeurs

### Vérifier si une boutique est connectée

```php
$store = Store::find(1);

if ($store->shopify_access_token) {
    // Boutique connectée via OAuth
    $token = $store->shopify_access_token; // Automatiquement déchiffré
} else {
    // Pas de token OAuth
}
```

### Appeler l'API Shopify

```php
use Illuminate\Support\Facades\Http;

$store = Store::find(1);

$response = Http::withHeaders([
    'X-Shopify-Access-Token' => $store->shopify_access_token,
])->get("https://{$store->shopify_shop_url}/admin/api/2024-01/products.json");

$products = $response->json('products');
```

### Gestion des erreurs

Le contrôleur `ShopifyOAuthController` gère automatiquement :
- ❌ Paramètres manquants → Redirection avec erreur
- ❌ State CSRF invalide → Redirection avec erreur de sécurité
- ❌ Échec de l'échange de token → Log + redirection avec erreur
- ❌ Permissions insuffisantes → Message d'erreur

Tous les échecs sont loggés dans `storage/logs/laravel.log` avec le préfixe `Shopify OAuth:`.

---

## 🧪 Tests

### Test 1 : Connexion complète

1. Aller sur `/stores`
2. Créer une boutique ou en sélectionner une
3. Cliquer sur **"Connecter Shopify"**
4. Saisir `votre-shop.myshopify.com`
5. Cliquer sur **"Connecter"**
6. **Attendu** : Redirection vers Shopify
7. Cliquer sur **"Installer l'application"**
8. **Attendu** : Retour sur `/stores` avec message de succès
9. **Attendu** : Badge vert "Shopify ✓" visible dans la colonne Intégrations

### Test 2 : Annulation

1. Suivre les étapes 1-6 du Test 1
2. Cliquer sur **"Annuler"** sur Shopify
3. **Attendu** : Retour sur `/stores` avec message d'erreur

### Test 3 : Sécurité CSRF

1. Suivre les étapes 1-6 du Test 1
2. Modifier manuellement le paramètre `state` dans l'URL de callback
3. **Attendu** : Erreur "state invalide"

### Test 4 : Permissions

1. Se connecter en tant que **client**
2. Essayer de connecter la boutique d'un **autre client**
3. **Attendu** : Message "Vous n'avez pas la permission"

### Test 5 : Token chiffré

```bash
# Accéder à la base de données
mysql -u root zlms

# Vérifier que le token est bien chiffré
SELECT id, name, shopify_access_token FROM stores WHERE shopify_access_token IS NOT NULL;
```

**Attendu** : La colonne `shopify_access_token` contient une chaîne chiffrée incompréhensible (pas le token en clair).

---

## 🐛 Dépannage

### Erreur : "client_id manquant"

**Cause** : Variables `.env` non configurées

**Solution** :
```bash
# Vérifier le fichier .env
SHOPIFY_CLIENT_ID=...
SHOPIFY_CLIENT_SECRET=...

# Vider le cache de configuration
php artisan config:clear
```

### Erreur : "redirect_uri ne correspond pas"

**Cause** : L'URL de callback configurée dans Shopify ne correspond pas à `SHOPIFY_REDIRECT_URI`

**Solution** :
1. Aller sur https://partners.shopify.com/
2. Ouvrir votre application
3. Vérifier que `http://127.0.0.1:8000/shopify/callback` est dans **Allowed redirection URL(s)**

### Erreur : "State invalide"

**Cause** : La session a expiré ou le cache de session ne fonctionne pas

**Solution** :
```bash
# Vérifier la configuration de session
php artisan config:show session

# Vérifier que SESSION_DRIVER=database dans .env
# Créer la table sessions si nécessaire
php artisan session:table
php artisan migrate
```

### Le token n'est pas déchiffré

**Cause** : La clé `APP_KEY` a changé depuis le chiffrement

**Solution** :
```bash
# Ne PAS régénérer APP_KEY si vous avez déjà des données chiffrées !
# Sinon, tous les tokens existants seront inutilisables

# Si vous devez absolument régénérer :
# 1. Exporter les tokens déchiffrés
# 2. Régénérer la clé : php artisan key:generate
# 3. Ré-importer et ré-chiffrer les tokens
```

---

## 📚 Ressources Officielles

- [Shopify OAuth Documentation](https://shopify.dev/docs/apps/auth/oauth)
- [Shopify API Reference](https://shopify.dev/docs/api/admin-rest)
- [Laravel Encryption](https://laravel.com/docs/13.x/encryption)

---

## ✅ Checklist de Déploiement

- [ ] Créer une application Shopify sur https://partners.shopify.com/
- [ ] Configurer les variables `.env` (CLIENT_ID, CLIENT_SECRET, REDIRECT_URI)
- [ ] Vérifier que `APP_KEY` est défini et stable
- [ ] Tester le flux OAuth complet en développement
- [ ] Configurer l'URL de callback HTTPS en production
- [ ] Vérifier les permissions utilisateur (rôles admin/client uniquement)
- [ ] Tester la déconnexion/reconnexion
- [ ] Vérifier que le token est bien chiffré en base de données
- [ ] Monitorer les logs pour détecter les erreurs OAuth

---

**Date de création** : 17 août 2026  
**Développeur** : ATIDIGA (via Kiro AI)  
**Version** : 1.0
