# 🔧 Fix : DecryptException sur /stores

## ❌ Problème Rencontré

```
Illuminate\Contracts\Encryption\DecryptException
The payload is invalid.
```

Cette erreur apparaît sur la page `/stores` après avoir ajouté le cast `encrypted` au modèle `Store`.

---

## 🔍 Cause du Problème

### Explication Technique

1. **Avant** : La colonne `shopify_access_token` contenait des tokens **en clair** (non chiffrés)
2. **Modification** : Ajout du cast `'shopify_access_token' => 'encrypted'` dans le modèle
3. **Erreur** : Laravel tente de **déchiffrer** les anciennes valeurs en clair, ce qui échoue

### Pourquoi ça échoue ?

Le cast `encrypted` indique à Laravel que **toutes** les valeurs lues depuis la BDD doivent être déchiffrées. Mais les tokens existants n'ont jamais été chiffrés, donc Laravel ne peut pas les déchiffrer.

**Analogie** : C'est comme essayer d'ouvrir une lettre qui n'a jamais été mise dans une enveloppe.

---

## ✅ Solution Appliquée

### Commande Artisan Créée

```bash
php artisan stores:clean-invalid-tokens
```

Cette commande :
1. ✅ Trouve toutes les boutiques avec un `shopify_access_token` non vide
2. ✅ Affiche le nombre de tokens à nettoyer
3. ✅ Demande confirmation
4. ✅ Met tous les tokens à `NULL`
5. ✅ Les boutiques peuvent ensuite être reconnectées via OAuth

### Utilisation

```bash
# Avec confirmation
php artisan stores:clean-invalid-tokens

# Sans confirmation (automatique)
php artisan stores:clean-invalid-tokens --force
```

---

## 🔐 Comment Ça Fonctionne Maintenant

### Flux de Chiffrement Automatique

1. **Connexion OAuth Shopify** → Token reçu : `shpat_abc123...`
2. **Sauvegarde en BDD** :
   ```php
   $store->update([
       'shopify_access_token' => 'shpat_abc123...'
   ]);
   ```
3. **Laravel chiffre automatiquement** (grâce au cast)
4. **Stocké en BDD** : `eyJpdiI6IkxhcmF2ZWxFbmNyeXB0ZWQi...` (valeur chiffrée)

### Flux de Déchiffrement Automatique

1. **Lecture depuis la BDD** :
   ```php
   $token = $store->shopify_access_token;
   ```
2. **Laravel déchiffre automatiquement** (grâce au cast)
3. **Variable `$token`** : `shpat_abc123...` (valeur en clair utilisable)

---

## 🧪 Vérification

### Test 1 : Page /stores accessible

```bash
# Ouvrir le navigateur
http://127.0.0.1:8000/stores
```

**Attendu** : La page se charge sans erreur

### Test 2 : Tokens nettoyés

```sql
SELECT id, name, shopify_access_token 
FROM stores;
```

**Attendu** : La colonne `shopify_access_token` contient uniquement des `NULL`

### Test 3 : Nouvelle connexion OAuth

1. Cliquer sur "Connecter Shopify" pour une boutique
2. Compléter le flux OAuth
3. Vérifier que le token est bien enregistré

```sql
SELECT id, name, shopify_access_token 
FROM stores 
WHERE shopify_access_token IS NOT NULL;
```

**Attendu** : La colonne `shopify_access_token` contient une longue chaîne chiffrée commençant par `eyJ...`

### Test 4 : Utilisation du token

```php
// Dans Tinker
$store = \App\Models\Store::whereNotNull('shopify_access_token')->first();
$token = $store->shopify_access_token; // Déchiffré automatiquement
echo substr($token, 0, 10); // Devrait afficher "shpat_..." ou similaire
```

**Attendu** : Le token est déchiffré automatiquement et utilisable

---

## 🚨 Scénarios d'Erreur

### Erreur : "The payload is invalid" après reconnexion

**Cause** : La clé `APP_KEY` a changé depuis le chiffrement

**Solution** :
```bash
# NE PAS changer APP_KEY si vous avez des données chiffrées !
# Si APP_KEY a changé, relancer la commande de nettoyage
php artisan stores:clean-invalid-tokens --force
```

### Erreur : "No application encryption key has been specified"

**Cause** : La clé `APP_KEY` n'est pas définie dans `.env`

**Solution** :
```bash
php artisan key:generate
```

⚠️ **ATTENTION** : Cette commande génère une nouvelle clé qui rend **tous** les tokens existants indéchiffrables. À utiliser uniquement sur un projet vierge ou après sauvegarde des tokens.

---

## 📝 Bonnes Pratiques

### ✅ À Faire

- Toujours utiliser le cast `encrypted` pour les données sensibles (tokens, mots de passe API)
- Nettoyer les anciennes valeurs en clair **avant** d'ajouter le cast
- Sauvegarder `APP_KEY` dans un gestionnaire de secrets (Vault, 1Password, etc.)
- Ne JAMAIS changer `APP_KEY` en production

### ❌ À Éviter

- Modifier `APP_KEY` après avoir chiffré des données
- Stocker des tokens en clair dans la base de données
- Partager `APP_KEY` dans le dépôt Git
- Utiliser le même `APP_KEY` entre environnements (dev/staging/prod)

---

## 🔄 Migration Future : Préserver les Tokens

Si vous devez absolument préserver les tokens existants lors de l'ajout du cast `encrypted` :

### Étape 1 : Créer une colonne temporaire

```php
Schema::table('stores', function (Blueprint $table) {
    $table->text('shopify_access_token_encrypted')->nullable()->after('shopify_access_token');
});
```

### Étape 2 : Migrer les données

```php
use Illuminate\Support\Facades\Crypt;

$stores = DB::table('stores')->whereNotNull('shopify_access_token')->get();

foreach ($stores as $store) {
    $encryptedToken = Crypt::encryptString($store->shopify_access_token);
    
    DB::table('stores')
        ->where('id', $store->id)
        ->update(['shopify_access_token_encrypted' => $encryptedToken]);
}
```

### Étape 3 : Supprimer l'ancienne colonne

```php
Schema::table('stores', function (Blueprint $table) {
    $table->dropColumn('shopify_access_token');
});
```

### Étape 4 : Renommer la nouvelle colonne

```php
Schema::table('stores', function (Blueprint $table) {
    $table->renameColumn('shopify_access_token_encrypted', 'shopify_access_token');
});
```

### Étape 5 : Ajouter le cast au modèle

```php
protected $casts = [
    'shopify_access_token' => 'encrypted',
];
```

---

## 📚 Références

- [Laravel Encryption Documentation](https://laravel.com/docs/13.x/encryption)
- [Eloquent Casting](https://laravel.com/docs/13.x/eloquent-mutators#attribute-casting)
- [APP_KEY Generation](https://laravel.com/docs/13.x/encryption#configuration)

---

**Date de résolution** : 17 août 2026  
**Développeur** : ATIDIGA (via Kiro AI)  
**Statut** : ✅ Résolu
