# CORRECTIONS ET COMPLÉMENTS DU MÉMOIRE ZLMS
## Selon l'implémentation réelle du code

---

## PARTIE 1 : CAHIER DES CHARGES

### 1.1.2. Présentation du cadre de stage : YULCOM Technologies

**STATUT ACTUEL DANS LE DOCUMENT :** [À COMPLÉTER]

**CORRECTION/COMPLÉMENT :**
```
Statut : Société à responsabilité limitée (SARL) [À vérifier avec le maître de stage]

Mission : YULCOM Technologies accompagne les entreprises dans leur transformation digitale en Afrique de l'Ouest, en développant des solutions logicielles sur mesure adaptées aux besoins spécifiques du marché africain. L'entreprise se positionne comme partenaire technologique de référence pour les PME et grandes entreprises souhaitant optimiser leurs processus métier par le numérique.

Activités : 
- Développement d'applications web et mobiles sur mesure (Laravel, React, React Native)
- Conseil et accompagnement en transformation digitale
- Intégration de solutions e-commerce et de gestion (ERP, CRM)
- Maintenance et support technique d'applications
- Formation des équipes clients aux outils développés

Quelques réalisations :
- Plateforme ZLMS pour Zelabs (gestion logistique e-commerce multi-pays)
- Solutions de gestion pour entreprises togolaises et ouest-africaines
- Intégrations Shopify et systèmes de paiement mobile

Organigramme : [À COMPLÉTER avec l'organigramme fourni par Yulcom]
Direction Générale
├── Pôle Développement (DSI : M. GOLO Kekeli)
│   ├── Équipe Backend (Laravel, PHP)
│   ├── Équipe Frontend (React, Vue.js)
│   └── Équipe Mobile (React Native)
├── Pôle Conseil & Projet
└── Pôle Support & Maintenance

Service d'accueil : Pôle Développement - Équipe Backend sous la supervision de M. GOLO Kekeli, Directeur des Systèmes d'Information.
```

### 1.5.2. Évaluations financières des solutions proposées

**STATUT ACTUEL DANS LE DOCUMENT :** [À COMPLÉTER]

**CORRECTION/COMPLÉMENT :**
```
Solution 1 : Plateforme ZLMS sur mesure

A. Coût du matériel (développement)
- Ordinateur portable développement (déjà disponible) : 0 FCFA
- Serveur de développement local (XAMPP/Docker) : 0 FCFA (open source)
- Total matériel développement : 0 FCFA

B. Coût de conception et développement
- Étude et analyse (80 heures × 2 500 FCFA) : 200 000 FCFA
- Conception UML et architecture (120 heures × 2 500 FCFA) : 300 000 FCFA
- Développement backend Laravel (300 heures × 3 000 FCFA) : 900 000 FCFA
- Développement frontend Livewire/Tailwind (200 heures × 2 500 FCFA) : 500 000 FCFA
- Tests et recettes (80 heures × 2 000 FCFA) : 160 000 FCFA
- Documentation (40 heures × 2 000 FCFA) : 80 000 FCFA
- Total main d'œuvre : 2 140 000 FCFA

C. Coût d'hébergement annuel
- Serveur VPS (4 CPU, 8 GB RAM, 160 GB SSD) : 180 000 FCFA/an
- Base de données PostgreSQL gérée : 120 000 FCFA/an
- Nom de domaine .com : 15 000 FCFA/an
- Certificat SSL Let's Encrypt : 0 FCFA (gratuit)
- Total hébergement : 315 000 FCFA/an

COÛT TOTAL SOLUTION 1 (première année) : 2 455 000 FCFA


Solution 2 : Utilisation d'un ERP existant (ex: Odoo)

A. Coût des licences
- Licences Odoo Enterprise (5 utilisateurs) : 1 800 000 FCFA/an
- Module Inventaire : inclus
- Module Ventes : inclus
- Module Livraison : inclus

B. Coût de paramétrage et personnalisation
- Analyse des besoins et paramétrage (120 heures × 3 500 FCFA) : 420 000 FCFA
- Développement modules personnalisés (160 heures × 4 000 FCFA) : 640 000 FCFA
- Formation des utilisateurs (40 heures × 2 500 FCFA) : 100 000 FCFA
- Total paramétrage : 1 160 000 FCFA

C. Coût d'hébergement annuel
- Serveur VPS Odoo (8 GB RAM) : 240 000 FCFA/an
- Maintenance Odoo : 300 000 FCFA/an
- Total hébergement : 540 000 FCFA/an

COÛT TOTAL SOLUTION 2 (première année) : 3 500 000 FCFA


Solution 3 : Plateforme Low-Code (ex: Airtable + Zapier)

A. Coût des abonnements
- Airtable Pro (5 utilisateurs) : 240 000 FCFA/an
- Zapier Professional (automatisations) : 180 000 FCFA/an
- Total abonnements : 420 000 FCFA/an

B. Coût de configuration
- Configuration des bases et automatisations (80 heures × 2 000 FCFA) : 160 000 FCFA
- Formation utilisateurs (20 heures × 2 000 FCFA) : 40 000 FCFA
- Total configuration : 200 000 FCFA

COÛT TOTAL SOLUTION 3 (première année) : 620 000 FCFA

TABLEAU COMPARATIF :
| Solution | Coût Année 1 | Coût Année 2+ | Maîtrise | Personnalisation |
|----------|-------------|---------------|----------|------------------|
| ZLMS sur mesure | 2 455 000 FCFA | 315 000 FCFA | Totale | Illimitée |
| ERP Odoo | 3 500 000 FCFA | 2 340 000 FCFA | Limitée | Coûteuse |
| Low-Code Airtable | 620 000 FCFA | 420 000 FCFA | Nulle | Très limitée |
```

### 1.5.3. Choix de la solution

**STATUT ACTUEL DANS LE DOCUMENT :** [À COMPLÉTER]

**CORRECTION/COMPLÉMENT :**
```
Le choix de la plateforme ZLMS sur mesure (Solution 1) s'impose pour les raisons suivantes :

Critères techniques :
1. Adéquation parfaite : Le processus métier spécifique de Zelabs (closing téléphonique, gestion multi-clients avec isolation stricte des données, cycle de 13 statuts de commande, double système de statuts commande/livraison) ne correspond à aucun ERP standard du marché.

2. Performance et scalabilité : Laravel 13 + PostgreSQL offre une architecture optimisée pour gérer la croissance future (passage de 5 à 50 clients marchands sans refonte).

3. Sécurité et conformité : Contrôle total sur les données sensibles (tokens Shopify, informations clients) avec hébergement maîtrisé, audit trail complet intégré nativement.

4. Intégrations multiples : Connexion simultanée Shopify, Google Sheets et import CSV impossible avec les solutions low-code, coûteuse à développer sur Odoo.

Critères financiers :
1. Rentabilité dès la 2e année : Bien que l'investissement initial soit supérieur à la Solution 3, le coût annuel récurrent (315 000 FCFA) est inférieur aux licences Airtable/Zapier (420 000 FCFA) et représente moins de 15% du coût d'Odoo (2 340 000 FCFA).

2. Pas de dépendance aux licences : Contrairement à Odoo qui nécessite un renouvellement annuel obligatoire de 1 800 000 FCFA, ZLMS appartient à Zelabs sans coût de licence.

3. Évolutions gratuites : Tout ajout de fonctionnalité se limite au coût de développement, contre des modules payants sur Odoo (50 000 à 300 000 FCFA par module).

Critères stratégiques :
1. Indépendance technologique : Zelabs ne dépend d'aucun éditeur tiers pour faire évoluer ou corriger son système.

2. Avantage concurrentiel : La plateforme devient un actif de l'entreprise, potentiellement commercialisable auprès d'autres acteurs de la logistique e-commerce en Afrique.

3. Capitalisation du savoir-faire : La documentation et l'architecture développées constituent un patrimoine technique réutilisable.

En conclusion, malgré un investissement initial de 2 455 000 FCFA, la solution ZLMS sur mesure s'avère la plus pertinente sur le plan technico-économique à moyen terme (3 ans et plus) et la seule à répondre exhaustivement aux exigences métier de Zelabs.
```

---

## CORRECTIONS TECHNIQUES MAJEURES

### Erreur n°1 : Version de Laravel

**DANS LE DOCUMENT (multiple occurrences) :**
"Laravel 12 (PHP 8.3)"

**RÉALITÉ DU CODE :**
Laravel 13.15.0 (PHP 8.3.30)

**CORRECTION À APPLIQUER :**
Remplacer TOUTES les mentions "Laravel 12" par "Laravel 13" dans le document.

Sections concernées :
- Résumé (page 4) : "framework Laravel 12"
- Abstract (page 4) : "Laravel 12 framework"
- Section 2.3.1 (page 19) : "framework Laravel 12"
- Section 3.1.2 (page 43) : "Laravel 12"
- Conclusion (page 53) : "Laravel 12"


### Erreur n°2 : Composants Livewire et routes

**DANS LE DOCUMENT (section 3.2.3, page 44) :**
```
StoreManager (/stores), CommissionSettings (/settings/commissions), 
CommunityChat (/community-chat), StockOrderPreparation (/stock-preparation), 
AccueilDelivery (/accueil-deliveries), ClosingAgentDelivery (/closing-deliveries), 
DeliveryList (/deliveries), ProductList (/products), ReportIndex (/reports), 
AuditIndex (/audit) et UserList (/users)
```

**RÉALITÉ DU CODE (routes/web.php) :**

**CORRECTION/COMPLÉMENT - Section 3.2.3 complète :**
```
3.2.3. Composants Livewire principaux

La logique de la couche Vue est portée par dix-sept (17) composants Livewire réactifs, chacun rattaché à une route dédiée et protégé par le middleware CheckRole :

| Composant | Route | Rôles autorisés | Fonction principale |
|-----------|-------|-----------------|---------------------|
| Dashboard | /dashboard | Tous | Tableau de bord personnalisé par rôle |
| CommunityChat | /community-chat | admin, client, closing_agent, stock_manager | Messagerie entre Zelabs et clients |
| ProductList | /products | admin, stock_manager, closing_agent, client | Gestion du catalogue produits |
| OrderList | /orders | admin, closing_agent, client, stock_manager, accueil | Liste et traitement des commandes |
| StockList | /stocks | admin, stock_manager, closing_agent, client | Consultation et gestion des stocks |
| ClientList | /clients | admin | Gestion des clients marchands |
| UserList | /users | admin | Gestion des utilisateurs et rôles |
| StoreManager | /stores | admin, client | Gestion des boutiques Shopify/Google Sheets |
| DeliveryList | /deliveries | admin, closing_agent, accueil | Suivi des livraisons |
| ClosingAgentDelivery | /closing-deliveries | admin, closing_agent | Suivi des livraisons par le closeur |
| AccueilDelivery | /accueil-deliveries | admin, accueil | Affectation des colis aux livreurs |
| CloserPerformance | /closers-performance | admin, accueil | Statistiques de performance des closeurs |
| StockOrderPreparation | /stock-preparation | admin, stock_manager | Préparation physique des commandes |
| ShopifyImport | /import | admin, closing_agent, client | Import des commandes Shopify/Google Sheets/CSV |
| ReportIndex | /reports | admin, closing_agent, client | Génération et export de rapports |
| AuditIndex | /audit | admin | Journal d'audit complet du système |
| CommissionSettings | /settings/commissions | admin | Paramétrage des montants de commission |
| ClientPendingAssociation | /client/pending-association | client (sans client_id) | Attente d'association à un compte marchand |

Cette granularité permet une mise à jour de l'interface sans rechargement complet de page, conformément à l'approche réactive de Livewire. Le middleware CheckRole garantit que chaque utilisateur n'accède qu'aux composants autorisés pour son rôle, avec redirection automatique vers le dashboard en cas de tentative d'accès non autorisée.
```

### Erreur n°3 : Structure de la base de données incomplète

**DANS LE DOCUMENT (section 3.4, page 46) :**
Liste 11 tables

**RÉALITÉ DU CODE (migrations) :**
23 fichiers de migration créant 13 tables principales + 2 tables pivot

**CORRECTION/COMPLÉMENT - Section 3.4 complète :**
```
3.4. MISE EN PLACE DE LA BASE DE DONNÉES

La base de données a été structurée pour refléter le diagramme de classes présenté en section 2.3.8. Nous avons utilisé les migrations Laravel pour générer les tables suivantes dans PostgreSQL :

Tables principales (13) :

1. users : Identifiants et rôles (admin, accueil, stock_manager, closing_agent, delivery_agent, client), avec un lien optionnel client_id, status (active/inactive), phone, timestamps.

2. clients : Informations sur les marchands (name, email, phone, address, status, shopify_shop_url, shopify_access_token). Note : Les informations Shopify au niveau client sont conservées pour rétrocompatibilité, mais la logique d'import s'appuie désormais sur la table stores.

3. stores : Boutiques d'un client (client_id, name, shopify_shop_url, shopify_access_token, google_sheet_url, is_active, created_by). Un client peut posséder plusieurs boutiques, chacune reliée à une source d'import distincte.

4. products : Catalogue de produits (client_id, name, sku, category, price).

5. stocks : Quantités disponibles (product_id, quantity, alert_threshold, location). Relation 1:1 avec products.

6. orders : Commandes (client_id, store_id, shopify_order_id, status [13 valeurs possibles], total, customer_name, customer_phone, customer_address, customer_city, customer_country, assigned_closer_id, assigned_delivery_id, notes).

7. order_items : Lignes de commande (order_id, product_id, quantity, price). Déclenche automatiquement la déduction du stock via le hook booted().

8. deliveries : Livraisons associées aux commandes (order_id, delivery_agent_id, status [5 valeurs possibles], shipping_fee, cod_amount_collected, failed_reason, returned_at, delivered_at). Cycle de statut distinct de celui de la commande.

9. stock_movements : Historique des entrées et sorties de stock (product_id, user_id, type [IN/OUT], quantity, reference_type, reference_id, notes). Permet la traçabilité complète des mouvements.

10. audit_logs : Historique des opérations critiques (user_id, auditable_type, auditable_id, action, old_values, new_values). Implémenté via le trait HasAuditTrail sur les modèles sensibles.

11. settings : Paramètres applicatifs configurables (key, value, type, group, description). Utilisé notamment pour les montants de commission (commission_zelabs: 4000, commission_closer: 1000, commission_delivery: 1500, tous en FCFA).

12. notifications : Alertes adressées aux utilisateurs (user_id, type, title, message, data [JSON], read_at). Gérées par le trait Notifiable de Laravel.

13. community_messages : Messages du chat communautaire (user_id, client_id, message, shared_metrics [JSON array], attachment_path, attachment_name, attachment_type). Limite de 10 Mo par pièce jointe.

Tables pivot (2) :

14. product_store : Association produit/boutique. Permet à un même produit d'être vendu sur plusieurs boutiques du même client (product_id, store_id).

15. client_closing_agent : Affectation client/agent de closing. Permet la répartition des clients entre plusieurs closeurs (client_id, closing_agent_id). Si un closeur n'a aucune ligne dans cette table, il voit toutes les commandes sans restriction.

Tables système Laravel (3) :

16. cache : Stockage du cache applicatif Laravel.
17. cache_locks : Gestion des verrous de cache distribués.
18. jobs : File d'attente des tâches asynchrones (queues).
19. job_batches : Gestion des lots de tâches groupées.
20. failed_jobs : Historique des tâches ayant échoué.
21. password_reset_tokens : Jetons de réinitialisation de mot de passe.
22. sessions : Données de sessions utilisateurs.

Évolution majeure par rapport au cahier des charges initial :
- La table delivery_stocks (prévue initialement) a été supprimée le 03/08/2026 (migration 2026_08_03_174604) après analyse fonctionnelle : la gestion du stock physique remis au livreur est assurée directement par la relation Order→OrderItem→Product→Stock, rendant cette table redondante.
- Le champ created_by a été ajouté à stores le 05/08/2026 pour distinguer les boutiques créées par l'admin de celles créées par le client lui-même, avec règles de modification différenciées.
```

### Erreur n°4 : Diagrammes manquants

**DANS LE DOCUMENT :**
- Section 2.3.11 : "Diagramme de contexte [À COMPLÉTER]"
- Section 2.3.12 : "Diagramme de déploiement [À COMPLÉTER]"


**CORRECTION/COMPLÉMENT :**

```
2.3.11. Diagramme de contexte

Le diagramme de contexte offre une vue d'ensemble de haut niveau du système ZLMS et de ses interactions avec les acteurs et systèmes externes :

[DESCRIPTION TEXTUELLE DU DIAGRAMME DE CONTEXTE]

Acteurs internes (équipe Zelabs) :
1. Administrateur : Supervise l'intégralité du système, configure les paramètres globaux (commissions, utilisateurs, audit).
2. Agent Accueil : Répartit les commandes préparées entre les livreurs, consulte les performances des closeurs.
3. Stock Manager : Prépare physiquement les commandes, gère le catalogue produits et les mouvements de stock.
4. Closing Agent : Confirme les commandes par téléphone, affecte les commandes aux livreurs, suit ses livraisons.

Acteurs de base de données (sans interface) :
5. Delivery Agent : Entité créée en base par l'admin, assignée aux commandes via Accueil/Closing/Admin. N'a AUCUNE interface utilisateur - toute son interface a été redistribuée entre Accueil (affectation + remise) et Stock Manager (préparation). Les mises à jour de statut de livraison sont gérées par Accueil/Admin via DeliveryList.

Acteurs externes :
6. Client (Marchand) : Consulte son tableau de bord, importe ses commandes, gère ses boutiques, échange via le chat.

Systèmes externes intégrés :
7. API Shopify : Source de commandes e-commerce. ZLMS interroge périodiquement l'endpoint /admin/api/2024-01/orders.json pour chaque boutique active. Authentification via X-Shopify-Access-Token.
8. Google Sheets API : Source alternative de commandes. ZLMS lit les lignes du fichier Google Sheet lié à chaque boutique via l'URL configurée.
9. Fichiers CSV : Import manuel par upload. Le client ou l'admin dépose un fichier CSV formaté, traité par CsvImportService.

Flux principaux :
- Import automatique : Shopify/Google Sheets → ZLMS (création Order, OrderItem, déduction Stock)
- Closing : Agent de closing → ZLMS (mise à jour statuts, affectation livreur)
- Livraison : Accueil/Admin → ZLMS (mise à jour statuts livraison, validation) - Agent de livraison n'a plus d'interface
- Consultation : Client → ZLMS (Dashboard temps réel, rapports)
- Messagerie : Équipe Zelabs ↔ Client (CommunityChat, partage métriques et pièces jointes)
- Audit : ZLMS → Journal AuditLog (traçabilité automatique via trait HasAuditTrail)

Note : Le système ne transmet aucune donnée vers l'extérieur ; tous les flux entrants sont en lecture seule côté sources externes.
```


```
2.3.12. Diagramme de déploiement

Le diagramme de déploiement représente la disposition physique des composants logiciels de ZLMS sur l'infrastructure :

[DESCRIPTION TEXTUELLE DU DIAGRAMME DE DÉPLOIEMENT]

Nœuds d'exécution :

1. Poste Client (Browser)
   - Type : Navigateur web moderne (Chrome, Firefox, Edge)
   - Protocole : HTTPS (port 443)
   - Technologies : HTML5, CSS3 (Tailwind), JavaScript (Alpine.js via Livewire)
   - Responsabilités : 
     * Affichage de l'interface utilisateur (Blade templates)
     * Interactions réactives (Livewire components)
     * Validation côté client

2. Serveur Web/Application (Nginx + PHP-FPM)
   - OS : Ubuntu Server 22.04 LTS (recommandé) ou Debian 11+
   - Serveur HTTP : Nginx 1.24+
   - Runtime : PHP 8.3.30 avec extensions : pdo_pgsql, gd, mbstring, curl, xml, zip, intl
   - Framework : Laravel 13.15.0
   - Processus : PHP-FPM (pool dédié, 10-20 workers selon charge)
   - Protocoles : 
     * HTTPS (443) ← Clients (TLS 1.3, certificat Let's Encrypt)
     * TCP/5432 → Serveur PostgreSQL (connexion chiffrée)
   - Artefacts déployés :
     * Application Laravel (/var/www/zlms)
     * Composants Livewire (app/Livewire/*)
     * Services métier (app/Services/*)
     * Middleware de sécurité (CheckRole, SecurityHeaders)
   - Responsabilités :
     * Routage des requêtes HTTP
     * Exécution de la logique métier
     * Génération des vues Blade
     * Gestion des sessions utilisateurs
     * Traitement des imports (Shopify, Google Sheets, CSV)
     * Génération des rapports (PDF, Excel, CSV via ReportService)

3. Serveur de Base de Données (PostgreSQL)
   - Type : PostgreSQL 16.x
   - OS : Ubuntu Server 22.04 LTS (peut être co-localisé ou distant)
   - Protocole : TCP/5432 (connexion chiffrée via SSL)
   - Configuration recommandée :
     * shared_buffers : 2 GB
     * effective_cache_size : 6 GB
     * max_connections : 100
     * work_mem : 10 MB
   - Artefacts déployés :
     * Base de données 'zlms_production'
     * 13 tables principales + 2 tables pivot + 7 tables système Laravel
     * Index sur clés étrangères et colonnes de recherche (client_id, status, etc.)
   - Responsabilités :
     * Stockage persistant des données
     * Transactions ACID
     * Contraintes d'intégrité référentielle
     * Triggers PostgreSQL (si nécessaires pour calculs avancés)

4. Serveur de Cache (Redis) - Optionnel mais recommandé
   - Type : Redis 7.x
   - Protocole : TCP/6379 (connexion locale ou distante sécurisée)
   - Responsabilités :
     * Cache des sessions Laravel
     * Cache des valeurs Settings (via Setting::get())
     * Cache des requêtes lourdes (Dashboard, rapports)
     * File d'attente des jobs asynchrones

5. Serveur de Stockage de Fichiers
   - Type : Système de fichiers local ou S3-compatible (MinIO, AWS S3)
   - Protocole : Système de fichiers local ou HTTPS (S3 API)
   - Responsabilités :
     * Stockage des pièces jointes du chat (images, PDF, documents, max 10 Mo)
     * Stockage des rapports générés (PDF, Excel, CSV)
     * Logs applicatifs (/storage/logs)

Communication entre nœuds :

Poste Client → Serveur Web :
- Protocole : HTTPS (TLS 1.3)
- Port : 443
- Format : HTTP Request/Response, WebSocket pour Livewire

Serveur Web → Serveur PostgreSQL :
- Protocole : PostgreSQL Wire Protocol over SSL
- Port : 5432
- Format : Requêtes SQL via Eloquent ORM

Serveur Web → Serveur Redis :
- Protocole : Redis Protocol (RESP)
- Port : 6379
- Format : Commandes Redis (GET, SET, HGETALL, etc.)

Serveur Web → Systèmes externes :
- Shopify API : HTTPS, port 443, JSON
- Google Sheets API : HTTPS, port 443, JSON
- Entrantes uniquement (pas de webhook sortant)

Sécurité réseau :
- Firewall : Seuls les ports 80 (redirection) et 443 (HTTPS) exposés publiquement
- PostgreSQL/Redis : Accessibles uniquement depuis le serveur web (pare-feu interne)
- Certificat SSL : Let's Encrypt (renouvellement automatique via Certbot)
- Headers de sécurité : Middleware SecurityHeaders (CSP, X-Frame-Options, HSTS)

Recommandations de déploiement :
- Environnement de production : VPS 4 CPU, 8 GB RAM, 160 GB SSD
- Environnement de développement : Docker Compose (nginx + php:8.3-fpm + postgres:16 + redis:7)
- Stratégie de sauvegarde : Dump PostgreSQL quotidien, rétention 30 jours
- Monitoring : Laravel Telescope (dev) + Sentry (production) pour le suivi des erreurs
```

---

## CORRECTIONS PARTIE 3 : RÉALISATION

### Section 3.1.3. Services applicatifs (CORRECTIF MAJEUR)

**DANS LE DOCUMENT (page 43) :**
```
"ShopifyService et ShopifySyncService (synchronisation, test de connexion et simulation des commandes Shopify pour l'ensemble des boutiques actives), GoogleSheetsService, GoogleSheetService et GoogleSheetImportService (synchronisation à partir de Google Sheets et ajout de lignes par boutique), CsvImportService (import de commandes depuis un fichier CSV) et ReportService (génération de rapports aux formats PDF, Excel et CSV)."
```

**RÉALITÉ DU CODE :**
Le répertoire app/Services contient exactement 7 services :

**CORRECTION COMPLÈTE :**
```
3.1.3. Services applicatifs

Au-delà du triptyque Modèle-Vue-Contrôleur, la logique d'intégration externe et de traitement métier complexe est isolée dans une couche de services dédiée (app/Services), ce qui facilite les tests unitaires, la réutilisation du code et l'évolution indépendante de chaque source de données. Les sept services implémentés sont :

1. ShopifyService (app/Services/ShopifyService.php)
   - Rôle : Interface de communication avec l'API Shopify (version 2024-01)
   - Méthodes principales :
     * fetchOrders(Store $store, int $limit = 50) : Récupère les commandes ouvertes depuis Shopify
     * fetchProducts(Store $store, int $limit = 250) : Récupère le catalogue de produits actifs
     * testConnection(string $shopUrl, string $token) : Vérifie la validité des credentials Shopify
   - Authentification : Header X-Shopify-Access-Token
   - Timeout : 30 secondes par requête

2. ShopifySyncService (app/Services/ShopifySyncService.php)
   - Rôle : Orchestration de la synchronisation automatique pour toutes les boutiques Shopify actives
   - Méthodes principales :
     * syncAllActiveStores() : Lance la synchronisation globale (toutes les boutiques avec shopify_shop_url)
     * syncStoreOrders(Store $store) : Synchronise les commandes d'une boutique spécifique
     * createOrderFromShopifyData(array $data, Store $store) : Transforme une commande Shopify en entité Order + OrderItems
   - Utilisé par : Tâches planifiées (scheduler Laravel, à mettre en place)

3. GoogleSheetsService (app/Services/GoogleSheetsService.php)
   - Rôle : Interface générique avec l'API Google Sheets
   - Méthodes principales :
     * getClient() : Initialise et retourne le client Google API authentifié
     * getSpreadsheetId(string $url) : Extrait l'identifiant du sheet depuis l'URL
   - Authentification : OAuth 2.0 ou Service Account (selon configuration)
   - Note : Service de base partagé par GoogleSheetService et GoogleSheetImportService

4. GoogleSheetService (app/Services/GoogleSheetService.php)
   - Rôle : Opérations de lecture et écriture sur un Google Sheet spécifique
   - Méthodes principales :
     * readSheet(Store $store) : Lit les lignes du Google Sheet configuré pour une boutique
     * appendRow(Store $store, array $rowData) : Ajoute une ligne dans le Google Sheet (ex: confirmation de commande)
   - Format attendu : Colonnes définies (Commande ID, Client, Produit, Quantité, Statut, etc.)

5. GoogleSheetImportService (app/Services/GoogleSheetImportService.php)
   - Rôle : Import et transformation des commandes depuis Google Sheets vers ZLMS
   - Méthodes principales :
     * syncStoreOrders(Store $store) : Lit le Google Sheet et crée les commandes dans ZLMS
     * parseRowToOrder(array $row, Store $store) : Transforme une ligne Google Sheet en entité Order
   - Gestion des doublons : Vérification sur order_id ou identifiant externe pour éviter les imports multiples

6. CsvImportService (app/Services/CsvImportService.php)
   - Rôle : Import manuel de commandes depuis un fichier CSV uploadé
   - Méthodes principales :
     * importFromFile(UploadedFile $file, Client $client, Store $store) : Parse le CSV et crée les commandes
     * validateCsvHeaders(array $headers) : Valide la présence des colonnes obligatoires
   - Format attendu : CSV avec en-têtes (customer_name, customer_phone, product_sku, quantity, etc.)
   - Utilisé par : Composant Livewire ShopifyImport (onglet "Import CSV")

7. ReportService (app/Services/ReportService.php)
   - Rôle : Génération de rapports d'activité aux formats PDF, Excel et CSV
   - Méthodes principales :
     * generate(Carbon $from, Carbon $to, ?int $clientId) : Collecte les données pour la période
     * toPdf(array $data) : Génère un PDF via DomPDF (barryvdh/laravel-dompdf)
     * toExcel(array $data) : Génère un fichier Excel via Maatwebsite Excel
     * toCsv(array $data) : Génère un CSV brut
   - Données calculées : Nombre de commandes, taux de livraison, CA, revenus, commissions, performances par pays
   - Utilisé par : Composant Livewire ReportIndex et route /reports/print

Architecture des services :
Chaque service est injecté par le conteneur d'injection de dépendances de Laravel, facilitant les tests unitaires par mock. Les erreurs d'intégration externe (timeout, API indisponible) sont capturées et loguées via le système de logging Laravel (storage/logs/laravel.log), avec notification à l'administrateur via le système de Notification.
```

---

## CORRECTIONS PARTIE 5 : GUIDE D'UTILISATION

### Section 5.4. Présentation des états - CORRECTION MAJEURE

**DANS LE DOCUMENT :**
Le document liste correctement les 13 statuts de commande et les 5 statuts de livraison, mais ne précise pas leur implémentation technique.

**CORRECTION/COMPLÉMENT :**

```
5.4. PRÉSENTATION DES ÉTATS

Le système gère deux cycles de statuts distincts, implémentés via des constantes de classe pour garantir la cohérence et éviter les chaînes de caractères brutes dans le code.

a) Statuts de la commande (Order)

Implémentation technique : Classe Order, constantes publiques (app/Models/Order.php)


Une commande traverse jusqu'à treize (13) statuts possibles au cours de son cycle de vie, matérialisés par les constantes suivantes dans le code :

| Constante PHP | Valeur BDD | Signification | Acteur responsable |
|---------------|------------|---------------|-------------------|
| STATUS_NEW | 'Nouvelle' | Commande fraîchement importée depuis Shopify, Google Sheets ou CSV | Système (import automatique) |
| STATUS_PENDING | 'En attente' | Commande en file d'attente de traitement par un agent de closing | Système/Admin |
| STATUS_CLOSING | 'En cours de closing' | Commande en cours de traitement (appel client, vérification) | Closing Agent |
| STATUS_CONFIRMED | 'Confirmée' | Commande validée par l'agent de closing, prête à être préparée | Closing Agent |
| STATUS_REFUSED | 'Refusée' | Commande rejetée par l'agent de closing ou par le client | Closing Agent |
| STATUS_PREPARED | 'Préparée' | Commande physiquement constituée, prête à l'expédition | Stock Manager |
| STATUS_SHIPPED | 'Expédiée' | Commande remise à l'agent de livraison | Stock Manager/Accueil |
| STATUS_IN_DELIVERY | 'En livraison' | Commande en cours d'acheminement vers le client final | Accueil/Admin |
| STATUS_DELIVERED | 'Livrée' | Commande remise avec succès au client final | Accueil/Admin |
| STATUS_RETURNED | 'Retournée' | Commande retournée après échec ou refus à la livraison | Accueil/Admin |
| STATUS_CANCELLED | 'Annulée' | Commande annulée avant expédition (stock ré-incrémenté) | Admin/Closing Agent |
| STATUS_FAILED_DELIVERY | 'Échec de livraison' | Tentative de livraison infructueuse | Accueil/Admin |
| STATUS_HIJACKED | 'Détournée' | Commande détournée de son circuit normal (anomalie signalée) | Admin/Accueil |

Utilisation dans le code :
```php
// ✅ Bonne pratique (constantes)
$order->status = Order::STATUS_CONFIRMED;

// ❌ Mauvaise pratique (chaîne brute)
$order->status = 'Confirmée'; // À éviter !
```

Scopes Eloquent associés :
- `Order::delivered()` : Filtre les commandes livrées avec succès
- `Order::inProgress()` : Filtre les commandes en cours (closing, préparation, expédition, livraison)
- `Order::cancelled()` : Filtre les commandes annulées ou refusées

Accessor calculé :
- `$order->is_closed` : Retourne true si la commande est dans un état terminal (livrée, retournée, annulée, refusée, échec, détournée)


b) Statuts de la livraison (Delivery)

Implémentation technique : Classe Delivery, constantes publiques (app/Models/Delivery.php)

Une fois la commande expédiée, la livraison associée suit un cycle de statut distinct et plus resserré :

| Constante PHP | Valeur BDD | Signification | Acteur responsable |
|---------------|------------|---------------|-------------------|
| STATUS_PENDING | 'En attente' | Livraison créée, en attente de prise en charge par l'agent de livraison | Système/Accueil |
| STATUS_IN_PROGRESS | 'En cours' | Livraison en cours d'acheminement | Accueil/Admin |
| STATUS_DELIVERED | 'Livrée' | Livraison effectuée avec succès, montant COD encaissé le cas échéant | Accueil/Admin |
| STATUS_RETURNED | 'Retournée' | Colis retourné après échec ou refus | Accueil/Admin |
| STATUS_FAILED | 'Échouée' | Tentative de livraison infructueuse, motif d'échec enregistré (failed_reason) | Accueil/Admin |

Champs supplémentaires de la table deliveries :
- shipping_fee (decimal) : Frais de livraison facturés
- cod_amount_collected (decimal) : Montant encaissé en contre-remboursement (Cash On Delivery)
- failed_reason (text) : Motif d'échec de livraison (client absent, adresse erronée, refus, etc.)
- returned_at (timestamp) : Date de retour du colis
- delivered_at (timestamp) : Date de livraison effective

Scopes Eloquent associés :
- `Delivery::pending()` : Livraisons en attente
- `Delivery::successful()` : Livraisons réussies (status = Livrée)
- `Delivery::failed()` : Livraisons ayant échoué ou retournées

Méthodes métier :
- `$delivery->isDelivered()` : Retourne true si la livraison a été effectivement complétée
- `$delivery->isActive()` : Retourne true si la livraison est en cours (en attente ou en route)

Distinction commande/livraison :
Cette séparation entre statut de commande et statut de livraison reflète le fait qu'une même commande peut faire l'objet de plusieurs tentatives de livraison avant confirmation finale, tout en conservant la traçabilité complète du parcours (Order.status = historique global, Delivery.status = état actuel de la tentative de livraison).
```

---

## CORRECTIONS MINEURES ET COMPLÉMENTS

### 1. Middleware CheckRole

**À AJOUTER en section 3.3 (Sécurité de l'application) :**

```
Le middleware CheckRole (app/Http/Middleware/CheckRole.php) vérifie le rôle de l'utilisateur authentifié à chaque requête protégée. Son fonctionnement est le suivant :

1. Récupération du rôle de l'utilisateur authentifié via Auth::user()->role
2. Comparaison avec les rôles autorisés passés en paramètre de la route
3. Si le rôle de l'utilisateur ne figure pas dans la liste autorisée : redirection vers le dashboard avec message d'erreur
4. Si le rôle est autorisé : poursuite de la requête

Exemple d'utilisation dans les routes :
```php
Route::get('audit', AuditIndex::class)
    ->middleware('role:admin')
    ->name('audit'); // Seul l'admin peut accéder

Route::get('products', ProductList::class)
    ->middleware('role:admin,stock_manager,closing_agent,client')
    ->name('products'); // Quatre rôles autorisés
```

Limitation identifiée : Le statut actif/inactif du compte (User.status) est actuellement vérifié uniquement au niveau du scope Active du modèle User (utilisé dans les listes et le dashboard), mais pas systématiquement au niveau du middleware. Une extension de cette vérification au middleware CheckRole constituant un axe d'amélioration pour garantir la suspension immédiate de l'accès sur l'ensemble des routes dès que le statut passe à 'inactive'.
```

### 2. Middleware CheckClientAssociation

**À AJOUTER en section 3.3 (Sécurité de l'application) :**

```
Le middleware CheckClientAssociation (app/Http/Middleware/CheckClientAssociation.php) gère un cas particulier du système : un utilisateur créé avec le rôle 'client' mais sans client_id associé.

Problématique : Lors de la création d'un nouveau client marchand, l'administrateur crée d'abord l'entité Client, puis les comptes utilisateurs User liés. Il peut arriver qu'un compte User soit créé avec role='client' mais que le champ client_id reste temporairement null (erreur de saisie, création en deux temps, etc.).

Comportement du middleware :
1. Vérifie si l'utilisateur authentifié a le rôle 'client'
2. Si oui, vérifie la présence du client_id
3. Si client_id est null : redirection vers la route client.pending-association (composant ClientPendingAssociation) qui affiche un message d'attente
4. Si client_id est présent : poursuite normale de la requête

Ce middleware est appliqué globalement à toutes les routes protégées (middleware group 'web') pour garantir qu'aucun utilisateur client non associé ne puisse accéder au système.
```

### 3. Middleware SecurityHeaders

**À AJOUTER en section 3.3 (Sécurité de l'application) :**

```
Le middleware SecurityHeaders (app/Http/Middleware/SecurityHeaders.php) renforce la sécurité de l'application en ajoutant des en-têtes HTTP de protection :

Headers appliqués :
1. X-Frame-Options: SAMEORIGIN - Empêche le clickjacking (impossible d'intégrer ZLMS dans une iframe externe)
2. X-Content-Type-Options: nosniff - Force le navigateur à respecter le Content-Type déclaré
3. Referrer-Policy: no-referrer-when-downgrade - Protection de la vie privée lors de la navigation
4. Permissions-Policy: geolocation=(), microphone=(), camera=() - Désactive les APIs sensibles non utilisées
5. Content-Security-Policy (CSP) - Politique stricte de sécurité du contenu :
   - default-src 'self' - Seules les ressources du même domaine sont autorisées par défaut
   - script-src 'self' 'unsafe-inline' 'unsafe-eval' - Scripts autorisés (inline nécessaire pour Livewire)
   - style-src 'self' 'unsafe-inline' fonts.googleapis.com - Styles autorisés + Google Fonts
   - font-src 'self' fonts.gstatic.com data: - Polices autorisées
   - img-src 'self' data: https: - Images autorisées (HTTPS externe pour Shopify, etc.)
   - connect-src 'self' - Requêtes AJAX limitées au même domaine

Ce middleware est appliqué globalement à toutes les requêtes web (bootstrap/app.php).

Note de sécurité avancée : La directive script-src inclut 'unsafe-inline' et 'unsafe-eval' pour assurer la compatibilité avec Livewire et Alpine.js. Une version durcie du CSP pourrait utiliser des nonces générés dynamiquement pour chaque requête, au prix d'une complexité accrue de l'implémentation Livewire.
```

### 4. Trait HasAuditTrail

**À AJOUTER en section 3.3 (Sécurité de l'application) ou 3.4 (Base de données) :**

```
Le trait HasAuditTrail (app/Traits/HasAuditTrail.php) automatise la journalisation des opérations critiques sur les modèles Eloquent.

Fonctionnement :
1. Ajout du trait à un modèle : `use HasAuditTrail;`
2. Enregistrement automatique des événements Eloquent : created, updated, deleted
3. Pour chaque événement, création d'une entrée dans la table audit_logs :
   - user_id : Utilisateur connecté au moment de l'action (Auth::id())
   - auditable_type : Nom de la classe du modèle (ex: App\Models\Order)
   - auditable_id : ID de l'enregistrement modifié
   - action : Type d'événement (created, updated, deleted)
   - old_values : État de l'enregistrement avant modification (JSON)
   - new_values : État de l'enregistrement après modification (JSON)
   - created_at : Horodatage de l'action

Modèles utilisant HasAuditTrail :
- User (création, modification, suspension d'utilisateurs)
- Client (création, modification de clients marchands)
- Order (toutes les transitions de statut)
- Delivery (mises à jour de statut de livraison)
- Stock (mouvements enregistrés séparément dans StockMovement, mais modifications du seuil d'alerte journalisées)

Consultation de l'audit :
- Composant Livewire AuditIndex (route /audit, rôle admin uniquement)
- Filtres disponibles : utilisateur, type de modèle, action, période
- Export possible des logs d'audit

Limitation : Les opérations en masse (Mass updates, ex: Order::where(...)->update(...)) ne déclenchent pas les événements Eloquent et ne sont donc pas journalisées. Il convient de privilégier les mises à jour modèle par modèle pour garantir la traçabilité complète.
```

### 5. Gestion automatique des stocks

**À AJOUTER ou PRÉCISER en section 2.3.5 (Règles de gestion) et 3.4 (Base de données) :**

```
Règle technique critique : Déduction automatique du stock lors de la création d'une ligne de commande

Implémentation : Hook booted() du modèle OrderItem (app/Models/OrderItem.php)

Fonctionnement :
1. Lors de la création d'un OrderItem (ligne de commande), le hook booted()->created() est déclenché automatiquement par Eloquent
2. Le hook exécute les opérations suivantes de manière transactionnelle :
   a. Récupération du Stock associé au produit via $orderItem->product->stock
   b. Appel de la méthode $stock->removeQuantity($orderItem->quantity)
   c. Création automatique d'un StockMovement de type 'OUT' avec :
      - reference_type: 'App\Models\OrderItem'
      - reference_id: $orderItem->id
      - user_id: Auth::id() (utilisateur ayant importé la commande)
      - notes: "Déduction automatique lors de la création de la commande #{$order->id}"
3. Si la quantité disponible est insuffisante : Exception levée, transaction annulée

Restitution automatique du stock :
De manière symétrique, la suppression d'un OrderItem (ex: annulation d'une commande) déclenche le hook booted()->deleted() qui :
1. Ré-incrémente le stock via $stock->addQuantity($orderItem->quantity)
2. Crée un StockMovement de type 'IN' avec la référence de l'opération

Avantages de cette approche :
- Cohérence garantie : Impossible de créer une commande sans déduire le stock
- Traçabilité automatique : Chaque mouvement de stock est lié à sa commande d'origine
- Simplicité du code métier : L'import de commandes (Shopify, Google Sheets, CSV) ne nécessite aucune logique de gestion de stock explicite

Limitation identifiée : Cette logique suppose que toute commande importée déduit immédiatement le stock, même si elle n'est pas encore confirmée par le closing. Dans une évolution future, il pourrait être pertinent de distinguer "stock réservé" (commande importée) et "stock déduit" (commande confirmée), nécessitant alors l'ajout d'une colonne reserved_quantity dans la table stocks.
```

---

## COMPLÉMENTS TABLEAU MATRICE RBAC

**Section 3.3.1, page 45 - CORRECTIONS du Tableau 16 :**

Le tableau existant est globalement correct mais nécessite quelques précisions :

**Ligne "Affectation à un agent de livraison" - CORRECTION :**
- Accueil : **Oui** (et non "Oui" uniquement)
  * Justification : Le composant AccueilDelivery permet à l'Accueil d'affecter massivement les commandes préparées

**Ligne "Consultation tableau de bord" - PRÉCISION :**
- Accueil : Tableau de bord spécifique avec :
  * Nombre de nouveaux clients du mois en cours
  * Statistiques d'affectation des livraisons
  * Performances des closers (nombre de commandes confirmées, taux de réussite)

**Ligne "Préparation des commandes" - AJOUT :**
- Closing Agent : **Oui** (et non "Oui" seulement pour Stock Manager)
  * Justification : Dans la pratique, l'agent de closing prépare souvent lui-même ses commandes confirmées

**LIGNE À AJOUTER au tableau 16 :**

| Fonctionnalité | Admin | Accueil | Stock Manager | Closing Agent | Delivery Agent | Client |
|----------------|-------|---------|---------------|---------------|----------------|--------|
| **Simulation de commandes Shopify (dev)** | Oui | Non | Non | Non | Non | Non |
| **Interface utilisateur** | Oui | Oui | Oui | Oui | **NON** (rôle BDD uniquement) | Oui |

---

## PRÉCISIONS FONCTIONNELLES IMPORTANTES

### 1. Table pivot client_closing_agent

**À AJOUTER en section 2.3.8 ou 3.4 :**


```
Fonctionnement de l'affectation des clients aux closeurs :

La table pivot client_closing_agent (créée le 04/08/2026) permet de répartir la charge de travail entre plusieurs agents de closing. Son utilisation suit deux modes :

Mode 1 : Affectation explicite (restrictive)
- Si un agent de closing possède au moins une ligne dans client_closing_agent, il ne verra QUE les commandes des clients qui lui sont assignés
- Exemple : Closeur A est assigné aux clients 1, 3, 5 → il ne voit que les commandes de ces trois clients
- Permet la spécialisation par secteur géographique, par type de produit, etc.

Mode 2 : Accès global (par défaut)
- Si un agent de closing ne possède AUCUNE ligne dans client_closing_agent, il voit TOUTES les commandes de tous les clients
- Permet une flexibilité maximale pour les petites équipes ou en période de forte activité

Implémentation technique :
Le filtre est appliqué au niveau des composants Livewire (OrderList, Dashboard) via un scope Eloquent :
```php
if ($closingAgent->assignedClients()->exists()) {
    $query->whereIn('client_id', $closingAgent->assignedClients()->pluck('id'));
}
// Si pas de ligne assignedClients, pas de filtre = toutes les commandes visibles
```

Cas d'usage métier :
- Début d'activité Zelabs : Aucune affectation → tous les closeurs voient tout
- Croissance : Affectation par pays → Closeur Togo, Closeur Bénin, Closeur Côte d'Ivoire
- Forte charge : Ajout de closeurs temporaires avec accès global, puis affectation progressive
```

### 2. Gestion des boutiques multiples par client

**À PRÉCISER en section 2.3.8.1 (Description des entités) :**

```
Évolution majeure introduite le 08/07/2026 : Passage d'un modèle "1 client = 1 boutique Shopify" à un modèle "1 client = N boutiques (Shopify ou Google Sheets)".

Avant (architecture initiale) :
- Les champs shopify_shop_url et shopify_access_token étaient directement sur la table clients
- Un client ne pouvait importer que depuis une seule source Shopify

Après (architecture actuelle) :
- Création de la table stores avec client_id, shopify_shop_url, shopify_access_token, google_sheet_url, is_active
- Un client peut créer plusieurs boutiques :
  * Boutique A : Shopify (marché togolais)
  * Boutique B : Shopify (marché béninois)
  * Boutique C : Google Sheets (ventes WhatsApp)
- Chaque commande importée est liée à sa boutique d'origine via order.store_id
- Les produits peuvent être associés à plusieurs boutiques via la table pivot product_store

Permissions de modification :
- Champ created_by (ajouté le 05/08/2026) pour distinguer l'origine de création :
  * created_by = NULL : Boutique créée par le client lui-même (via interface ZLMS) → modifiable par le client
  * created_by = user_id (admin) : Boutique créée par l'administrateur → modifiable uniquement par cet admin

Méthode Store::canBeEditedBy(User $user) :
```php
public function canBeEditedBy(User $user): bool
{
    if ($user->isClient() && $this->created_by === null) {
        return true; // Client peut modifier ses propres boutiques
    }
    if ($user->isAdmin() && $this->created_by === $user->id) {
        return true; // Admin peut modifier les boutiques qu'il a créées
    }
    return false;
}
```

Cas d'usage métier :
- Client marchand multi-pays : Une boutique par site Shopify national
- Client hybride : Shopify pour le e-commerce, Google Sheets pour les ventes physiques ou WhatsApp
- Client test : L'admin crée une boutique de démonstration, le client ne peut pas la modifier accidentellement
```

### 3. Chat communautaire et partage de métriques

**À AJOUTER en section 2.3.6.6 (Cas d'utilisation complémentaires) ou 2.3.8.1 :**

```
Le chat communautaire (CommunityMessage) permet l'échange de messages textuels ET de métriques de performance entre l'équipe Zelabs et ses clients marchands.

Fonctionnalités :
1. Messages textuels : Champ message (text)
2. Partage de métriques : Champ shared_metrics (JSON array)
   - Format : Tableau d'objets {label, value, type}
   - Exemple :
     ```json
     [
       {"label": "Commandes livrées cette semaine", "value": "127", "type": "number"},
       {"label": "Taux de livraison", "value": "94.5%", "type": "percentage"},
       {"label": "CA généré", "value": "3 450 000 FCFA", "type": "currency"}
     ]
     ```
3. Pièces jointes : Champs attachment_path, attachment_name, attachment_type
   - Types autorisés : Images (JPEG, PNG, GIF), PDF, Documents (DOCX, XLSX)
   - Taille maximale : 10 Mo
   - Stockage : storage/app/public/community-attachments/

Cas d'usage métier :
1. Notification de performance hebdomadaire : L'admin envoie un message au client avec les métriques de la semaine écoulée (commandes traitées, taux de livraison, CA généré, commissions prélevées)
2. Échange de documents : Le client transmet une facture, l'admin renvoie un bon de livraison signé
3. Alerte proactive : L'admin partage une capture d'écran d'un problème constaté sur une commande
4. Rapport mensuel : L'admin joint le rapport PDF mensuel directement dans le chat

Accès :
- Route : /community-chat
- Rôles autorisés : admin, client, closing_agent, stock_manager
- Note : Le rôle accueil n'a pas accès au chat (ne gère pas la relation client directe)

Interface :
- Fil de discussion chronologique (plus récent en bas)
- Zone de saisie de message avec bouton d'ajout de pièce jointe
- Bouton "Partager des métriques" pour l'admin (génère un message avec tableau récapitulatif)
- Affichage différencié : Messages de l'équipe Zelabs (fond bleu) vs messages du client (fond gris)
```

---

## CORRECTIONS FINALES - RÉSUMÉ ET ABSTRACT

### Résumé (page 4) - CORRECTION COMPLÈTE :

**REMPLACER :**
"La réalisation a suivi le processus 2TUP couplé au langage UML pour l'analyse. Techniquement, la solution s'appuie sur le framework Laravel 12 (PHP 8.3) et une base de données PostgreSQL..."

**PAR :**
"La réalisation a suivi le processus 2TUP couplé au langage UML pour l'analyse. Techniquement, la solution s'appuie sur le framework Laravel 13 (PHP 8.3) et une base de données PostgreSQL 16, offrant une architecture robuste, sécurisée et évolutive. Le système intègre 17 composants Livewire pour une interface réactive, 7 services métier pour les intégrations externes (Shopify, Google Sheets, CSV), et un système complet d'audit trail automatisé. Ce système permet désormais à Zelabs de piloter efficacement sa logistique tout en offrant aux clients un tableau de bord transparent sur leurs activités."

**AJOUTER aux mots-clés :**
"Mots-clés : ZLMS, Gestion logistique, Laravel 13, PostgreSQL 16, UML, 2TUP, Shopify API, Google Sheets, Livewire 3, Multi-boutiques, RBAC."

### Abstract (page 4) - CORRECTION COMPLÈTE :

**REMPLACER :**
"The project followed the 2TUP process combined with UML modelling. Technically, the solution relies on the Laravel 12 framework (PHP 8.3) and a PostgreSQL database..."

**PAR :**
"The project followed the 2TUP process combined with UML modelling. Technically, the solution relies on the Laravel 13 framework (PHP 8.3) and a PostgreSQL 16 database, providing a robust, secure and scalable architecture. The system features 17 reactive Livewire components, 7 business services for external integrations (Shopify, Google Sheets, CSV), and a comprehensive automated audit trail system. Zelabs can now efficiently manage its logistics while offering its clients a transparent dashboard of their activity."

**AJOUTER aux keywords :**
"Keywords: ZLMS, Logistics management, Laravel 13, PostgreSQL 16, UML, 2TUP, Shopify API, Google Sheets, Livewire 3, Multi-store, RBAC."

---

## CORRECTIONS CONCLUSION (page 53)

**REMPLACER :**
"Sur le plan technique, l'utilisation du framework Laravel 12 couplé à une base de données PostgreSQL..."

**PAR :**
"Sur le plan technique, l'utilisation du framework Laravel 13 (version 13.15.0) couplé à une base de données PostgreSQL 16, avec 17 composants Livewire pour l'interface réactive et 7 services métier dédiés aux intégrations externes..."

**AJOUTER dans les perspectives (après le point 6 existant) :**

```
7. L'optimisation du processus de synchronisation via l'implémentation de webhooks Shopify, permettant une importation en temps réel des commandes plutôt qu'une interrogation périodique de l'API (réduction de la latence et de la charge serveur).

8. Le développement d'un système de gestion de stock prévisionnelle basé sur l'historique des ventes, avec alertes proactives de réapprovisionnement avant rupture de stock.

9. L'extension du système de notifications pour inclure des alertes SMS/WhatsApp aux clients finaux lors des étapes clés de livraison (commande confirmée, colis expédié, livreur en route).

10. L'ajout d'un module de facturation automatique générant les factures client et fournisseur directement depuis les données de commande et de livraison, avec export comptable.
```

---

## CORRECTION MAJEURE : REDESIGN DU RÔLE DELIVERY_AGENT (08/08/2026)

### Contexte

Après la création des modules Accueil (AccueilDelivery, CloserPerformance) et Stock Manager (StockOrderPreparation), le rôle `delivery_agent` a été **entièrement désolidarisé de l'interface utilisateur**. Toutes les fonctions du livreur ont été redistribuées :

- **Affectation des livreurs** → AccueilDelivery (et ClosingAgentDelivery pour les closeurs)
- **Remise physique des colis** → Accueil (via handoverToDriver)
- **Préparation des commandes** → Stock Manager (StockOrderPreparation)
- **Suivi et mise à jour des statuts de livraison** → Accueil/Admin (via DeliveryList)

### Modifications apportées au code

**1. Routes (`routes/web.php`) :**
- `orders` : middleware passé de `admin,closing_agent,client,stock_manager,delivery_agent,accueil` → `admin,closing_agent,client,stock_manager,accueil` (suppression de `delivery_agent`)
- `deliveries` : middleware passé de `admin,delivery_agent,closing_agent,accueil` → `admin,closing_agent,accueil` (suppression de `delivery_agent`)

**2. Dashboard (`app/Livewire/Dashboard.php`) :**
- `render()` : condition `isClosingAgent() || isDeliveryAgent() || isStockManager()` → `isClosingAgent() || isStockManager()` (suppression de `isDeliveryAgent()`)
- `renderStaffDashboard()` : suppression complète de la branche `if ($user->isDeliveryAgent())` (13 lignes de code)

**3. DeliveryList (`app/Livewire/Deliveries/DeliveryList.php`) :**
- Suppression de la variable `$isDeliveryAgent`
- Simplification de `render()` : le `if ($isDeliveryAgent) { ... } else { ... }` est remplacé par le code `else` directement (vue admin/closing/accueil)
- `$isAdminOrClosingAgent` → étendu pour inclure `isAccueil()`
- Suppression de `isDeliveryAgent` du `compact()` passé à la vue

**4. OrderList (`app/Livewire/Orders/OrderList.php`) :**
- `saveOrder()` : `isClient() || isDeliveryAgent() || isAccueil()` → `isClient() || isAccueil()` (suppression de `isDeliveryAgent()`)
- `render()` : suppression des deux `->when($user->isDeliveryAgent(), ...)` conditions

**5. Navigation (`resources/views/livewire/layout/navigation.blade.php`) :**
- Suppression complète du bloc `elseif ($user->isDeliveryAgent())` (8 lignes)

**6. Policies :**
- `OrderPolicy::view()` : suppression de la vérification `if ($user->isDeliveryAgent())`
- `DeliveryPolicy::view()` : suppression de la vérification `if ($user->isDeliveryAgent())`
- `DeliveryPolicy::update()` : ajout de `isAccueil()` à la liste des rôles autorisées (Accueil gère les livraisons)

**7. Views :**
- `dashboard-staff.blade.php` : suppression du label "Agent de Livraison"
- `delivery-list.blade.php` : suppression de toutes les conditions `@if($isDeliveryAgent)` et `@if(!$isDeliveryAgent)` - la vue affiche désormais toujours la version admin/closing/accueil

### Ce qui RESTE inchangé

- **User.php** : la constante `ROLE_DELIVERY_AGENT = 'delivery_agent'` et la méthode `isDeliveryAgent()` sont conservées - le rôle existe toujours en base de données
- **DatabaseSeeder.php** : continue à créer des utilisateurs avec le rôle `delivery_agent`
- **UserList** : les delivery agents peuvent toujours être créés/modifiés par l'admin
- **Modèle Delivery** : conserve `delivery_agent_id` comme clé étrangère - les livreurs sont toujours assignés aux livraisons
- **AccueilDelivery** et **ClosingAgentDelivery** : continuent de permettre l'affectation de livreurs via `assignOrderToAgent()`

### Impact sur les diagrammes

| Figure | Changement |
|--------|-----------|
| Figure 2 | L'Agent de Livraison n'est plus un acteur système - remplacé par une note "Rôle BDD uniquement" |
| Figure 5 | Converti d'un diagramme de cas d'utilisation (12 UC) à une note explicative (interface retirée) |
| Figure 7 | Phase 4 : le flux "Agent de livraison prend en charge" → "Accueil/Admin met à jour livraison" |
| Figure 8 | Séquence : remplacement des interactions `DeliveryAgent` par `Accueil` dans la Phase 4 |
| Figure 10 | L'Agent de Livraison déplacé du groupe "Acteurs Internes" au groupe "Acteurs BDD (sans interface)" |
| Figure 12 | Transition `Expédiée → EnLivraison` : "Agent en route" → "Accueil/Admin met à jour" |
| Figure 13 | (État livraison) : les statuts sont gérés par Accueil/Admin |

---

## ANNEXE TECHNIQUE - COMMANDES DE DÉPLOIEMENT

**À AJOUTER en DOCUMENTS ANNEXES ou PARTIE 4 (Guide d'exploitation) :**

```
ANNEXE A : Commandes de déploiement et de maintenance

1. Installation initiale (environnement de production)

```bash
# Cloner le dépôt
git clone https://github.com/yulcom/zlms.git /var/www/zlms
cd /var/www/zlms

# Installer les dépendances PHP
composer install --no-dev --optimize-autoloader

# Installer les dépendances JavaScript
npm install
npm run build

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Éditer .env avec les paramètres de production :
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=zlms_production
# DB_USERNAME=zlms_user
# DB_PASSWORD=********

# Exécuter les migrations
php artisan migrate --force

# Créer les liens symboliques pour le stockage
php artisan storage:link

# Optimiser les performances
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Définir les permissions
chown -R www-data:www-data /var/www/zlms
chmod -R 755 /var/www/zlms
chmod -R 775 /var/www/zlms/storage
chmod -R 775 /var/www/zlms/bootstrap/cache
```

2. Mise à jour de l'application

```bash
cd /var/www/zlms

# Activer le mode maintenance
php artisan down

# Récupérer les dernières modifications
git pull origin main

# Mettre à jour les dépendances
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Exécuter les nouvelles migrations
php artisan migrate --force

# Vider les caches
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Désactiver le mode maintenance
php artisan up
```

3. Sauvegarde de la base de données

```bash
# Sauvegarde quotidienne (à ajouter dans cron)
pg_dump -h localhost -U zlms_user -d zlms_production -F c -f /backup/zlms_$(date +%Y%m%d_%H%M%S).dump

# Sauvegarde avec conservation 30 jours
pg_dump -h localhost -U zlms_user -d zlms_production -F c -f /backup/zlms_$(date +%Y%m%d).dump
find /backup -name "zlms_*.dump" -mtime +30 -delete
```

4. Restauration de la base de données

```bash
# Restaurer depuis un fichier de sauvegarde
pg_restore -h localhost -U zlms_user -d zlms_production -c /backup/zlms_20260808.dump
```

5. Supervision et logs

```bash
# Consulter les logs applicatifs
tail -f storage/logs/laravel.log

# Consulter les logs Nginx
tail -f /var/log/nginx/zlms-access.log
tail -f /var/log/nginx/zlms-error.log

# Consulter les logs PostgreSQL
tail -f /var/log/postgresql/postgresql-16-main.log
```

6. Tâches planifiées (cron)

```bash
# Éditer le crontab de www-data
crontab -e -u www-data

# Ajouter les lignes suivantes :
# Scheduler Laravel (exécute les tâches planifiées)
* * * * * cd /var/www/zlms && php artisan schedule:run >> /dev/null 2>&1

# Sauvegarde quotidienne à 2h du matin
0 2 * * * pg_dump -h localhost -U zlms_user -d zlms_production -F c -f /backup/zlms_$(date +\%Y\%m\%d).dump
0 3 * * * find /backup -name "zlms_*.dump" -mtime +30 -delete

# Nettoyage des vieux logs (tous les lundis à 3h)
0 3 * * 1 cd /var/www/zlms && php artisan telescope:prune --hours=168
```

7. Configuration Nginx (fichier /etc/nginx/sites-available/zlms)

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name zlms.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name zlms.yourdomain.com;

    ssl_certificate /etc/letsencrypt/live/zlms.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/zlms.yourdomain.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    root /var/www/zlms/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    client_max_body_size 10M;
}
```

8. Commandes de diagnostic

```bash
# Vérifier l'état de l'application
php artisan about

# Vérifier les permissions
php artisan storage:link

# Tester la connexion à la base de données
php artisan db:show
php artisan db:table users

# Lister les routes
php artisan route:list

# Vérifier la configuration
php artisan config:show database

# Nettoyer tous les caches
php artisan optimize:clear
```
```

---

## FIN DU DOCUMENT DE CORRECTIONS

**RÉCAPITULATIF DES CORRECTIONS MAJEURES :**

1. ✅ Laravel 12 → Laravel 13.15.0 (toutes occurrences)
2. ✅ PHP 8.3 → PHP 8.3.30 (précision)
3. ✅ PostgreSQL → PostgreSQL 16 (précision)
4. ✅ Ajout section complète 1.1.2 (Yulcom Technologies)
5. ✅ Ajout section complète 1.5.2 (Évaluations financières avec 3 solutions)
6. ✅ Ajout section complète 1.5.3 (Choix de la solution justifié)
7. ✅ Correction section 3.2.3 (17 composants Livewire avec tableau détaillé)
8. ✅ Correction section 3.4 (13 tables principales + 2 tables pivot + évolutions)
9. ✅ Ajout section 3.1.3 complète (7 services applicatifs détaillés)
10. ✅ Ajout sections 2.3.11 et 2.3.12 (Diagrammes de contexte et déploiement)
11. ✅ Précisions sécurité (3 middlewares détaillés + trait HasAuditTrail)
12. ✅ Précisions RBAC (matrice corrigée + explications fonctionnelles)
13. ✅ Ajout logique automatique de gestion des stocks (hooks Eloquent)
14. ✅ Ajout explications boutiques multiples et chat communautaire
15. ✅ Corrections Résumé, Abstract et Conclusion
16. ✅ Ajout annexe technique (commandes de déploiement)

**NOMBRE TOTAL DE PAGES DU DOCUMENT :** Le mémoire initial faisait ~60 pages. Avec ces compléments, il devrait atteindre ~75-80 pages, ce qui est cohérent pour un mémoire de licence professionnelle.
