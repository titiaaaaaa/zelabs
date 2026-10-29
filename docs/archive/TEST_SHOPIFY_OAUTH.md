# 🧪 Test du Flux OAuth Shopify

## ✅ Correction Appliquée

**Problème** : La redirection Livewire ne fonctionnait pas  
**Solution** : Remplacé `redirect()->route()` par `$this->redirect(route())`

---

## 🔧 Étapes de Test

### 1. Prérequis
- ✅ Serveur Laravel démarré : `php artisan serve`
- ✅ Credentials configurés dans `.env` :
  ```
  SHOPIFY_CLIENT_ID=37cf8e194bb9273f5c6305a25075293a
  SHOPIFY_CLIENT_SECRET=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
  SHOPIFY_REDIRECT_URI=http://127.0.0.1:8000/shopify/callback
  ```

---

### 2. Test Complet du Flux

#### Étape A : Aller sur la page Boutiques
```
URL: http://127.0.0.1:8000/stores
```

**Attendu** : 
- Liste des boutiques s'affiche
- Colonne "Intégrations" visible

#### Étape B : Cliquer sur "Connecter Shopify"

**Attendu** :
- Modal s'ouvre avec le titre "Connecter Shopify"
- Champ de saisie pour le domaine Shopify
- Bouton vert "Connecter"

#### Étape C : Saisir un domaine Shopify de test

Exemple : `test-store.myshopify.com`

**Cliquer sur le bouton "Connecter"**

**Attendu** :
- Redirection vers une URL du type :
```
http://127.0.0.1:8000/shopify/connect?shop=test-store.myshopify.com&store_id=1
```

#### Étape D : Vérification de la redirection Shopify

**Attendu** :
- Nouvelle redirection automatique vers :
```
https://test-store.myshopify.com/admin/oauth/authorize?
  client_id=37cf8e194bb9273f5c6305a25075293a&
  scope=read_products,read_orders,read_inventory,write_orders&
  redirect_uri=http://127.0.0.1:8000/shopify/callback&
  state={RANDOM_STATE}
```

**Note** : Cette page Shopify affichera une erreur si le store n'existe pas réellement, c'est normal.

---

### 3. Test avec un vrai store Shopify (si disponible)

Si vous avez accès à une vraie boutique Shopify :

1. Utilisez le vrai domaine : `votre-boutique.myshopify.com`
2. Shopify affichera la page d'autorisation
3. Cliquez sur "Installer l'application"
4. **Attendu** : Retour sur `/stores` avec message "Connexion Shopify réussie !"

---

## 🐛 Tests de Cas d'Erreur

### Test 1 : Domaine vide
1. Cliquer sur "Connecter Shopify"
2. Laisser le champ vide
3. Cliquer sur "Connecter"

**Attendu** : Message d'erreur "Veuillez saisir le domaine Shopify."

### Test 2 : Domaine trop court
1. Saisir "ab"
2. Cliquer sur "Connecter"

**Attendu** : Message d'erreur "Le domaine Shopify est trop court."

### Test 3 : Permissions
1. Se connecter en tant que **client**
2. Essayer de connecter la boutique d'un **autre client**

**Attendu** : Message "Vous n'avez pas la permission de connecter cette boutique à Shopify."

---

## 📊 Vérification en Base de Données

Après une connexion OAuth réussie :

```sql
SELECT id, name, shopify_shop_url, 
       LENGTH(shopify_access_token) as token_length 
FROM stores 
WHERE shopify_access_token IS NOT NULL;
```

**Attendu** :
- `shopify_shop_url` : `test-store.myshopify.com`
- `token_length` : > 100 (token chiffré)

---

## ✅ Checklist de Validation

- [ ] Le bouton "Connecter Shopify" apparaît pour les boutiques sans token
- [ ] Le modal s'ouvre au clic
- [ ] La validation du formulaire fonctionne
- [ ] La redirection vers `/shopify/connect` fonctionne
- [ ] La redirection vers Shopify fonctionne
- [ ] Le state CSRF est généré et stocké en session
- [ ] Le callback traite correctement le code d'autorisation
- [ ] Le token est enregistré et chiffré en base
- [ ] Le badge "Shopify ✓" apparaît après connexion

---

## 🔍 Debug si Problème

### Vérifier les logs Laravel

```bash
Get-Content storage\logs\laravel.log -Tail 20
```

### Vérifier la session

```bash
php artisan tinker
```

```php
session()->all();
// Devrait contenir shopify_oauth_state après avoir cliqué sur "Connecter"
```

### Vérifier la route

```bash
php artisan route:list --name=shopify
```

**Attendu** :
```
shopify/connect
shopify/callback
```

---

## 📝 Notes Importantes

### Si vous voyez une erreur Shopify

**Erreur** : "This app is not available on this store"

**Cause** : La boutique n'existe pas ou l'application n'est pas installée

**Solution** : 
1. Utilisez une vraie boutique Shopify que vous possédez
2. Ou créez une boutique de développement sur partners.shopify.com

### Si le token n'est pas sauvegardé

**Vérifier** : `APP_KEY` dans `.env`

```bash
php artisan key:generate  # ⚠️ Ne le faire que si APP_KEY est vide !
```

---

**Date** : 17 août 2026  
**Statut** : ✅ Correction appliquée, prêt à tester
