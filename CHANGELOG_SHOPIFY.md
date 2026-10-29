# Changelog - Simplification Connexion Shopify

## [2.0.0] - 2026-08-18

### 🎉 Changements majeurs

#### Remplacement du système OAuth par connexion directe via token

**Avant :**
- Processus OAuth complexe en 2 étapes
- Configuration dans `.env` (CLIENT_ID, CLIENT_SECRET, REDIRECT_URI)
- Redirections vers Shopify et retour
- Gestion du state CSRF
- Problèmes de callback fréquents

**Après :**
- ✅ Connexion simple et directe
- ✅ Token d'accès collé directement dans l'interface
- ✅ Validation immédiate de la connexion
- ✅ Plus de problèmes de redirection
- ✅ Configuration par boutique (multi-boutiques facile)

### ✨ Nouvelles fonctionnalités

- **Interface améliorée** : Formulaire intuitif avec instructions intégrées
- **Test de connexion** : Bouton pour tester la connexion en 1 clic
- **Indicateurs visuels** : État de connexion visible (✓ connecté / ⚠️ non connecté)
- **Validation automatique** : La connexion est testée avant de sauvegarder
- **Documentation complète** : Guide détaillé pour obtenir le token

### 🔧 Améliorations techniques

- **Sécurité renforcée** : Tokens chiffrés automatiquement en base de données
- **Meilleure expérience** : Pas de redirections externes
- **Code simplifié** : Moins de dépendances et de configuration
- **Multi-boutiques** : Chaque boutique gère son propre token

### 📝 Modifications des fichiers

#### Ajoutés
- `docs/SHOPIFY_SETUP.md` - Guide utilisateur complet
- `MIGRATION_SHOPIFY.md` - Documentation de migration
- `CHANGELOG_SHOPIFY.md` - Ce fichier

#### Modifiés
- `app/Livewire/Stores/StoreManager.php`
  - Ajout de validation de connexion dans `save()`
  - Ajout de propriété `$showTokenField`
  - Test automatique de la connexion Shopify
  
- `resources/views/livewire/stores/store-manager.blade.php`
  - Interface complète redessinée
  - Champ textarea pour le token
  - Instructions intégrées
  - Indicateurs visuels de connexion
  
- `routes/web.php`
  - Suppression de `shopify/connect`
  - Suppression de `shopify/callback`
  
- `config/services.php`
  - Simplification de la config Shopify
  - Suppression de client_id, client_secret, redirect_uri
  
- `.env.example`
  - Mise à jour de la documentation
  - Suppression des variables OAuth

#### Dépréciés
- `app/Http/Controllers/ShopifyOAuthController.php`
  - Marqué comme déprécié
  - Conservé pour référence uniquement

### 🚀 Migration

#### Pour les utilisateurs existants
1. Aucune action requise si vos boutiques fonctionnent déjà
2. En cas de problème de connexion, mettez à jour le token via l'interface

#### Pour les nouvelles installations
1. Créez une application Shopify personnalisée
2. Copiez le token d'accès (commence par `shpat_`)
3. Collez-le dans l'interface de gestion des boutiques
4. C'est tout ! 🎉

### 📊 Impact sur les fonctionnalités

| Fonctionnalité | Avant | Après | Impact |
|----------------|-------|-------|---------|
| Connexion boutique | OAuth complexe | Token direct | ✅ Simplifié |
| Import produits | ✓ | ✓ | ✅ Identique |
| Import commandes | ✓ | ✓ | ✅ Identique |
| Sync automatique | ✓ | ✓ | ✅ Identique |
| Multi-boutiques | Limité | ✓ | ✅ Amélioré |
| Test connexion | ✗ | ✓ | ✅ Nouveau |

### 🔐 Sécurité

- ✅ Tokens chiffrés avec Laravel Encryption
- ✅ Validation des permissions avant modification
- ✅ Aucun token dans les logs ou URLs
- ✅ Validation de connexion avant sauvegarde

### 📖 Documentation

- Guide utilisateur complet : `docs/SHOPIFY_SETUP.md`
- Guide de migration : `MIGRATION_SHOPIFY.md`
- Instructions intégrées dans l'interface

### 🐛 Corrections de bugs

- ✅ Plus de problèmes de callback OAuth
- ✅ Plus d'erreurs de state CSRF
- ✅ Plus de redirections infinies
- ✅ Gestion correcte des tokens longs (migration TEXT)

### ⚠️ Breaking Changes

- Les routes `/shopify/connect` et `/shopify/callback` n'existent plus
- Les variables d'environnement `SHOPIFY_CLIENT_ID`, `SHOPIFY_CLIENT_SECRET` ne sont plus utilisées
- Le contrôleur `ShopifyOAuthController` est déprécié

### 🎯 Prochaines étapes

- [ ] Supprimer complètement `ShopifyOAuthController` (après période de grâce)
- [ ] Ajouter support webhooks Shopify
- [ ] Ajouter sync bidirectionnel (Zelabs → Shopify)
- [ ] Dashboard statistiques par boutique

### 💬 Feedback

Cette mise à jour simplifie grandement la connexion Shopify. Vos retours sont les bienvenus !

---

**Note** : Cette version est rétrocompatible. Les boutiques existantes continuent de fonctionner sans modification.
