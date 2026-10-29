# Simplification de l'Import - Retrait de Shopify

## 📋 Résumé des modifications

Toute la logique d'import Shopify a été retirée de la page d'import. L'application se concentre maintenant uniquement sur l'import via Google Sheets pour les commandes.

## ✅ Ce qui a été fait

### 1. Page d'Import Simplifiée
- ❌ **Retiré** : Section complète d'import Shopify (produits et commandes)
- ❌ **Retiré** : Système wizard en 3 étapes
- ❌ **Retiré** : Sélection de boutiques Shopify
- ❌ **Retiré** : Boutons "Importer Produits" et "Importer Commandes" Shopify
- ✅ **Conservé** : Import Google Sheets pour les commandes
- ✅ **Conservé** : KPIs et statistiques
- ✅ **Conservé** : Tableau des commandes récentes

### 2. Fichiers Renommés
```
AVANT                                          APRÈS
├── ShopifyImport.php                    →    ├── OrderImport.php
├── shopify-import.blade.php             →    ├── order-import.blade.php
└── Title: 'Import & Shopify'            →    └── Title: 'Import Commandes'
```

### 3. Composant Livewire Nettoyé
- ❌ Suppression de `syncShopifyProducts()`
- ❌ Suppression de `syncShopifyOrders()`
- ❌ Suppression de `$activeStep`, `$importSource`, `$selectedStoreId`
- ❌ Suppression des méthodes `setStep()`, `selectSource()`
- ❌ Suppression de la variable `$shopifyStores` dans render()
- ✅ Conservation de `syncGoogleSheets()` uniquement

### 4. Routes Mises à Jour
```php
// routes/web.php
use App\Livewire\Import\OrderImport; // au lieu de ShopifyImport

Route::get('import', OrderImport::class)
    ->middleware('role:admin,closing_agent,client')
    ->name('import');
```

## 🎯 Fonctionnalités Restantes

### Import Google Sheets
- ✅ Sélection du client (admin uniquement)
- ✅ ID du Google Sheet
- ✅ Bouton de synchronisation
- ✅ Messages de succès/erreur
- ✅ Affichage des erreurs détaillées

### Affichage des Commandes
- ✅ KPIs (Aujourd'hui, Nouvelles, En attente)
- ✅ Tableau des 8 dernières commandes
- ✅ Filtrage par client pour les utilisateurs clients

## 📦 Gestion Shopify Conservée

La gestion Shopify reste disponible via la page **Boutiques** :
- ✅ Configuration des boutiques avec URL et token
- ✅ Liaison produits/boutiques
- ✅ Google Sheets tracking par boutique

## 🔄 Alternative pour Import Shopify

Pour importer les produits et leur stock depuis Shopify à l'avenir :

### Option 1 : Import CSV Manuel
1. Exporter les produits depuis Shopify (Products → Export)
2. Créer une page d'import CSV dans Zelabs
3. Mapper les colonnes automatiquement

### Option 2 : Webhooks Shopify
1. Configurer des webhooks Shopify dans la boutique
2. Créer un endpoint dans Zelabs pour recevoir les events
3. Sync automatique en temps réel (products/create, products/update)

### Option 3 : Commande Artisan Planifiée
1. Créer une commande `php artisan shopify:sync-products`
2. Utiliser ShopifyService existant
3. Planifier avec le scheduler Laravel (quotidien ou hebdomadaire)

### Option 4 : Page Admin Dédiée
1. Créer une page "Sync Shopify" accessible uniquement aux admins
2. Boutons pour synchroniser produits/stocks par boutique
3. Logs détaillés des synchronisations

## 💡 Recommandation

Pour l'import de produits et stocks, je recommande l'**Option 3** :
- Utilise le code existant (`ShopifyService`)
- Pas d'interface utilisateur complexe nécessaire
- Sync automatique en arrière-plan
- Facile à monitorer via logs

Exemple d'implémentation :
```php
// app/Console/Commands/SyncShopifyProducts.php
public function handle(): int
{
    $stores = Store::whereNotNull('shopify_access_token')->get();
    
    foreach ($stores as $store) {
        $service = new ShopifyService();
        $result = $service->syncProducts($store);
        
        $this->info("Boutique {$store->name}: {$result['synced']} produits synchronisés");
    }
    
    return self::SUCCESS;
}

// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->command('shopify:sync-products')
        ->daily()
        ->at('03:00');
}
```

## 🐛 Fichiers à Nettoyer (Optionnel)

Ces fichiers peuvent être supprimés ou archivés car ils ne sont plus utilisés :
- ❌ `app/Http/Controllers/ShopifyOAuthController.php` (déjà marqué déprécié)
- ❌ `docs/SHOPIFY_SETUP.md` (si plus besoin du guide OAuth)
- ❌ `MIGRATION_SHOPIFY.md` (documentation historique)
- ❌ `CHANGELOG_SHOPIFY.md` (documentation historique)

⚠️ **À conserver** : `ShopifyService.php` et `ShopifySyncService.php` car ils peuvent être réutilisés pour l'import futur.

## ✨ Avantages de cette Simplification

1. **Interface Plus Claire** : Page d'import focalisée sur une seule source
2. **Moins de Code** : Réduction de ~50% du code dans OrderImport
3. **Moins de Confusion** : Plus de choix entre Shopify et Sheets
4. **Performance** : Moins de requêtes (pas de chargement des stores)
5. **Maintenance** : Code plus simple à maintenir

## 📝 Prochaines Étapes

1. ✅ Tester l'import Google Sheets
2. ✅ Vérifier que les commandes s'affichent correctement
3. 🔄 Décider de l'approche pour l'import Shopify futur
4. 🔄 Implémenter la solution choisie (commande Artisan recommandée)
5. 🔄 Documenter le nouveau workflow

---

**Date de modification** : 2026-10-29
**Réalisé par** : Kiro AI Assistant
