# Migration : OAuth Shopify → Connexion Directe par Token

## 📋 Vue d'ensemble

L'application a été migrée d'un système OAuth Shopify vers une connexion directe par token d'accès. Cette approche simplifie la configuration et améliore la fiabilité.

## ✅ Avantages

- **Plus simple** : Plus besoin de configurer OAuth avec client_id/client_secret
- **Plus rapide** : Connexion immédiate, pas de redirection OAuth
- **Plus stable** : Pas de problème de callback ou de state CSRF
- **Multi-boutiques** : Chaque boutique a son propre token indépendant
- **Sécurisé** : Les tokens sont chiffrés automatiquement dans la base de données

## 🔄 Changements effectués

### 1. Modèle Store
- ✅ Le champ `shopify_access_token` est maintenant utilisé directement
- ✅ Validation automatique de la connexion à la sauvegarde
- ✅ Chiffrement automatique du token

### 2. Interface de gestion des boutiques
- ✅ Nouveau formulaire avec champ pour coller le token
- ✅ Instructions intégrées pour obtenir le token
- ✅ Test de connexion en un clic
- ✅ Indicateur visuel de l'état de la connexion

### 3. Routes
- ❌ Suppression de `/shopify/connect` (OAuth)
- ❌ Suppression de `/shopify/callback` (OAuth)
- ✅ Gestion entièrement dans `/stores`

### 4. Configuration
- ✅ Simplification de `config/services.php`
- ✅ Mise à jour de `.env.example`
- ✅ Plus besoin de `SHOPIFY_CLIENT_ID` et `SHOPIFY_CLIENT_SECRET`

### 5. Contrôleurs
- ⚠️ `ShopifyOAuthController` marqué comme déprécié
- ✅ Toute la logique est maintenant dans `StoreManager` (Livewire)

## 📦 Fichiers modifiés

```
app/
├── Livewire/Stores/StoreManager.php          # Ajout validation connexion
├── Http/Controllers/ShopifyOAuthController.php # Marqué déprécié
├── Services/ShopifyService.php                # Inchangé (utilise déjà les tokens)
└── Models/Store.php                           # Inchangé

config/
└── services.php                               # Simplification config Shopify

resources/views/livewire/stores/
└── store-manager.blade.php                    # Nouvelle interface complète

routes/
└── web.php                                    # Suppression routes OAuth

docs/
└── SHOPIFY_SETUP.md                          # Nouveau guide utilisateur
```

## 🚀 Comment l'utiliser

### Pour les administrateurs

1. Allez dans **Gestion des Boutiques**
2. Cliquez sur **Nouvelle Boutique**
3. Remplissez les informations :
   - Nom de la boutique
   - Client associé
   - URL Shopify (ex: `mon-magasin.myshopify.com`)
   - Token d'accès (obtenu depuis Shopify Admin)
4. Cliquez sur **Créer et connecter**
5. La connexion est testée automatiquement

### Pour obtenir le token Shopify

Consultez le guide détaillé : [`docs/SHOPIFY_SETUP.md`](docs/SHOPIFY_SETUP.md)

Résumé rapide :
1. Admin Shopify → Paramètres → Applications et canaux de vente
2. Développer des applications → Créer une application
3. Configurer les permissions (read/write products, orders, inventory)
4. Installer l'application
5. Copier le token (commence par `shpat_`)

## 🔐 Sécurité

- ✅ Les tokens sont chiffrés avec Laravel Encryption (`encrypted` cast)
- ✅ Validation de la connexion avant sauvegarde
- ✅ Permissions vérifiées (seul le propriétaire peut modifier)
- ✅ Pas de token dans les logs ou URLs

## 🧪 Tests

Pour tester une boutique :
1. Créez une boutique avec un token valide
2. Cliquez sur l'icône ⚡ pour tester la connexion
3. Allez dans **Import & Shopify** pour importer des produits/commandes

## 📊 Importation des données

La page **Import & Shopify** reste identique :
- Sélectionnez votre boutique
- Cliquez sur **Importer les produits** ou **Importer les commandes**
- Les données sont synchronisées automatiquement

## 🔄 Migration des boutiques existantes

Si vous aviez des boutiques configurées avec OAuth :
1. Les tokens existants sont conservés
2. Si un token expire, modifiez la boutique et collez un nouveau token
3. Pas besoin de reconfigurer OAuth

## ❓ FAQ

### Que faire si le token expire ?
Créez une nouvelle application Shopify et mettez à jour le token dans la boutique.

### Puis-je avoir plusieurs boutiques ?
Oui, chaque boutique a son propre token indépendant.

### Les imports automatiques fonctionnent-ils toujours ?
Oui, les services d'import (`ShopifyService`, `ShopifySyncService`) utilisent déjà les tokens au niveau boutique.

### Comment revoquer l'accès ?
Désinstallez l'application dans Shopify Admin ou supprimez la boutique dans Zelabs.

## 🐛 Dépannage

| Erreur | Solution |
|--------|----------|
| 401 Unauthorized | Vérifiez que le token commence par `shpat_` et est complet |
| 403 Forbidden | Vérifiez les permissions de l'application Shopify |
| Erreur de connexion | Vérifiez l'URL Shopify et votre connexion Internet |
| Token invalide | Créez une nouvelle application Shopify |

## 📝 Notes de développement

- Le champ `shopify_access_token` dans la table `stores` a été étendu à TEXT (via migration)
- Le casting `encrypted` est appliqué automatiquement
- La validation de connexion appelle `ShopifyService::testConnection()`
- Les anciennes routes OAuth peuvent être supprimées du fichier `web.php` si non utilisées ailleurs

## 📞 Support

Pour toute question ou problème, contactez l'équipe de développement Zelabs.
