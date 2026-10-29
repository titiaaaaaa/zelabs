# DIAGRAMMES MERMAID COMPLETS POUR LE MÉMOIRE ZLMS
## Basés sur l'implémentation réelle du code

> **Note :** Tous ces diagrammes sont au format Mermaid et peuvent être visualisés dans :
> - Visual Studio Code (avec extension Mermaid)
> - GitHub/GitLab (rendu automatique)
> - https://mermaid.live (éditeur en ligne)
> - Word (via export PNG depuis mermaid.live)

> **⚠️ IMPORTANT - Base de données :**
> - **Environnement de développement :** MySQL 8.0 (DB_CONNECTION=mysql)
> - **Environnement de production :** PostgreSQL 16 (recommandé pour la production)
> - Les diagrammes mentionnent les deux selon le contexte (dev/prod)

---

## 1. DIAGRAMME DE CLASSES (Figure 1)

```mermaid
classDiagram
    direction TB
    
      class User {
          +int id
          +string name
          +string email
          +string password
          +string role [admin|accueil|stock_manager|closing_agent|delivery_agent|client]
          +int client_id
          +string phone
          +string status [active|inactive]
          +timestamp email_verified_at
          +timestamps
          +isAdmin() bool
          +isAccueil() bool
          +isClosingAgent() bool
          +isStockManager() bool
          +isDeliveryAgent() bool
          +isClient() bool
          +isZelabsTeam() bool
          +assignedClients() belongsToMany
          +assignedClosingOrders() hasMany
          +assignedDeliveries() hasMany
          +stockMovements() hasMany
          +auditLogs() hasMany
          +active() scope
          +withRole() scope
          +zelabsTeam() scope
          +ROLES array
          +ROLE_ADMIN/ACCUEIL/CLOSING_AGENT/STOCK_MANAGER/DELIVERY_AGENT/CLIENT constants
          +STATUS_ACTIVE/INACTIVE constants
      }

      class Client {
          +int id
          +string name
          +string email
          +string phone
          +text address
          +string status
          +timestamps
          +STATUS_ACTIVE/INACTIVE constants
          +active() scope
          +withStores() scope
          +withShopify() scope
          +users() hasMany
          +products() hasMany
          +stores() hasMany
          +orders() hasMany
          +closingAgents() belongsToMany
          +deliveries() hasManyThrough
      }

    class Store {
        +int id
        +int client_id
        +string name
        +string shopify_shop_url
        +string shopify_access_token
        +string google_sheet_url
        +boolean is_active
        +int created_by [nullable - migration 2026_08_05]
        +timestamps
        +canBeEditedBy(User) bool
        +isCreatedByClient() bool
        +products() belongsToMany
        +orders() hasMany
        +creator() belongsTo
    }

    class Product {
        +int id
        +int client_id
        +string name
        +string sku
        +string category
        +text description
        +decimal price
        +timestamps
        +getIsLowStockAttribute() bool
        +getAvailableQuantityAttribute() int
        +lowStock() scope
        +forClient() scope
        +forClientStore() scope
        +inCategory() scope
        +inActiveStores() scope
        +client() belongsTo
        +stock() hasOne
        +stockMovements() hasMany
        +orderItems() hasMany
        +stores() belongsToMany
    }

     class Stock {
         +int id
         +int product_id
         +int quantity
         +int alert_threshold
         +string location
         +timestamps
         +addQuantity(int) self
         +removeQuantity(int) self
         +isLow() bool
         +isEmpty() bool
         +low() scope
         +empty() scope
         +product() belongsTo
     }

    class StockMovement {
        +int id
        +int product_id
        +int user_id
        +string type [in|out|adjustment]
        +int quantity
        +string reference_type
        +int reference_id
        +text notes
        +created_at timestamp
        +entries() scope
        +exits() scope
        +adjustments() scope
        +forReference() scope
        +product() belongsTo
        +user() belongsTo
    }

      class Order {
          +int id
          +int client_id
          +int store_id
          +string shopify_order_id
          +string status [13 statuses possible]
          +decimal total
          +string customer_name
          +string customer_phone
          +text customer_address
          +string customer_city
          +string customer_country
          +int assigned_closer_id
          +int assigned_delivery_id
          +text notes
          +timestamps
          +STATUS_NEW..STATUS_HIJACKED constants (13 statuses)
          +getIsClosedAttribute() bool
          +withStatus() scope
          +delivered() scope
          +inProgress() scope
          +cancelled() scope
          +forClient() scope
          +forCountry() scope
          +ALL_STATUSES array
          +client() belongsTo
          +store() belongsTo
          +items() hasMany
          +delivery() hasOne
          +closer() belongsTo
          +deliveryAgent() belongsTo
      }

      class OrderItem {
          +int id
          +int order_id
          +int product_id
          +int quantity
          +decimal price
          +timestamps
          +getLineTotalAttribute() float
          +booted() hook: created→deduct stock, deleted→restore stock
          +order() belongsTo
          +product() belongsTo
      }

      class Delivery {
          +int id
          +int order_id
          +int delivery_agent_id
          +string status [5 statuses]
          +decimal shipping_fee
          +decimal cod_amount_collected
          +text failed_reason
          +timestamp returned_at
          +timestamp delivered_at
          +timestamps
          +STATUS_PENDING, IN_PROGRESS, DELIVERED, RETURNED, FAILED constants
          +isDelivered() bool
          +isActive() bool
          +pending() scope
          +successful() scope
          +failed() scope
          +forAgent() scope
          +ALL_STATUSES array
          +order() belongsTo
          +agent() belongsTo
      }

    class AuditLog {
        +int id
        +int user_id
        +string auditable_type
        +int auditable_id
        +string action [create|update|delete|status_change|login|logout]
        +json old_values
        +json new_values
        +created_at timestamp
        +ofAction() scope
        +forModel() scope
        +forUser() scope
        +recent() scope
        +user() belongsTo
        +auditable() morphTo
    }

    class Setting {
        +int id
        +string key
        +string value
        +string type
        +string group
        +text description
        +timestamps
        +get(string, mixed) mixed
        +set(string, mixed) bool
    }

    class Notification {
        +int id
        +int user_id
        +string type
        +string title
        +text message
        +json data
        +timestamp read_at
        +timestamps
        +user() belongsTo
        +unread() scope
        +ofType() scope
    }

     class CommunityMessage {
         +int id
         +int user_id
         +int client_id
         +text message
         +json shared_metrics
         +string attachment_path
         +string attachment_name
         +string attachment_type
         +timestamps
         +user() belongsTo
         +client() belongsTo
     }

    %% Relations principales
    User "1" --> "0..1" Client : appartient_a
    User "1" --> "*" Order : assigned_closer
    User "1" --> "*" Order : assigned_delivery
    User "1" --> "*" Delivery : assigned_deliveries
    User "*" --> "*" Client : closingAgents (pivot: client_closing_agent)
    User "1" --> "*" Store : creator (created_by)
    User "1" --> "*" StockMovement : effectue
    User "1" --> "*" AuditLog : crée
    User "1" --> "*" CommunityMessage : envoie
    User "1" --> "*" Notification : reçoit

    Client "1" --> "*" User : users
    Client "1" --> "*" Product : possède
    Client "1" --> "*" Store : possède
    Client "1" --> "*" Order : passe
    Client "1" --> "*" CommunityMessage : envoie
    Client "*" --> "*" User : closing_agents (pivot: client_closing_agent)

    Store "1" --> "*" Order : génère
    Store "*" --> "*" Product : products (pivot: product_store)
    Store "1" --> "0..1" User : creator (created_by)

    Product "1" --> "1" Stock : a_stock
    Product "1" --> "*" StockMovement : subit
    Product "1" --> "*" OrderItem : référencé_dans
    Product "*" --> "*" Store : stores (pivot: product_store)
    Product "1" --> "1" Client : appartient_a

    Order "1" --> "*" OrderItem : contient
    Order "1" --> "0..1" Delivery : génère
    Order "1" --> "1" Store : provient_de
    Order "1" --> "1" Client : appartient_a

    OrderItem "1" --> "1" Product : référence
    OrderItem "1" --> "1" Order : appartient

    Stock "1" --> "1" Product : concerne
    StockMovement "1" --> "1" Product : concerne
    StockMovement "1" --> "1" User : effectue

    Delivery "1" --> "1" Order : concerne
    Delivery "1" --> "1" User : agent (delivery_agent_id)

    AuditLog "1" --> "1" User : crée
    AuditLog "1" --> "1" auditable : polymorphe

    CommunityMessage "1" --> "1" User : envoie
    CommunityMessage "1" --> "1" Client : reçoit

    Notification "1" --> "1" User : reçoit
```

---

## 2. DIAGRAMME DE CAS D'UTILISATION - SYSTÈME (Figure 2)

Basé sur les routes définies dans `routes/web.php` avec middlewares de rôle.

```mermaid
graph TB
    subgraph Système["Système ZLMS"]
        UC1[S'authentifier]
        UC2[Gérer les utilisateurs]
        UC3[Gérer les clients]
        UC4[Gérer les produits]
        UC5[Gérer les stocks]
        UC6[Importer les commandes<br/>Shopify/Google Sheets/CSV]
        UC7[Traiter les commandes<br/>(confirmer/refuser/statut)]
        UC8[Affecter les livraisons]
        UC9[Suivre les livraisons]
        UC10[Consulter le tableau de bord]
        UC11[Générer des rapports]
        UC12[Consulter l'audit]
        UC13[Gérer les boutiques]
        UC14[Chat communautaire]
        UC15[Paramétrer les commissions]
        UC16[Assigner des closeurs aux clients]
        UC17[Voir performances des closeurs]
        UC18[Attendre association client]
        UC19[Préparer les commandes]
        UC20[Affecter et remettre au livreur<br/>(AccueilDelivery)]
        UC21[Gérer livraisons closing<br/>(ClosingAgentDelivery)]
    end
    
    Admin((Administrateur))
    Accueil((Accueil))
    StockMgr((Stock Manager))
    Closer((Agent Closing))
    Client((Client Marchand))
    DeliveryNote([Agent Livraison<br/>N/A - pas d'interface<br/>Rôle base de données uniquement])
    
    %% Admin - accès complet à toutes les fonctionnalités (routes/web.php: toutes les routes role:admin)
    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
    Admin --> UC16
    Admin --> UC17
    Admin --> UC18
    Admin --> UC19
    Admin --> UC20
    Admin --> UC21
    
    %% Accueil - NO dashboard (redirecté vers /accueil-deliveries - Dashboard.php:49-51)
    %% Routes: orders, deliveries, accueil-deliveries, closers-performance, dashboard(redirect)
    Accueil --> UC1
    Accueil --> UC7
    Accueil --> UC9
    Accueil --> UC17
    Accueil --> UC20
    
    %% Stock Manager - routes: dashboard, products, stocks, stock-preparation, import, reports, community-chat
    StockMgr --> UC1
    StockMgr --> UC4
    StockMgr --> UC5
    StockMgr --> UC6
    StockMgr --> UC10
    StockMgr --> UC11
    StockMgr --> UC14
    StockMgr --> UC19
    
    %% Closing Agent - routes: dashboard, orders, products, stocks, closing-deliveries, import, reports, community-chat
    Closer --> UC1
    Closer --> UC4
    Closer --> UC5
    Closer --> UC6
    Closer --> UC7
    Closer --> UC9
    Closer --> UC10
    Closer --> UC11
    Closer --> UC14
    Closer --> UC21
    
    %% Delivery Agent - NO application interface (retiré après création d'Accueil & Stock Manager)
    %% Le livreur est créé en base par admin, affecté à des commandes (AccueilDelivery, ClosingAgentDelivery, OrderList)
    %% mais n'a aucun accès à l'application - tout son travail est géré par Accueil et Stock Manager
    DeliveryNote -.->|affecté via| UC8
    DeliveryNote -.->|affecté via| UC20
    DeliveryNote -.->|affecté via| UC21
    
    %% Client Marchand - routes: dashboard, products, stocks, stores, import, reports, community-chat, client/pending-association
    Client --> UC1
    Client --> UC4
    Client --> UC5
    Client --> UC6
    Client --> UC10
    Client --> UC11
    Client --> UC13
    Client --> UC14
    Client --> UC18
    
    style Système fill:#e1f5ff
```

---

## 3. DIAGRAMME DE CAS D'UTILISATION - ADMINISTRATEUR (Figure 3)

Basé sur `UserList`, `ClientList`, `StoreManager`, `StockList`, `ProductList`, `DeliveryList`, `ClosingAgentDelivery`, `StockOrderPreparation`, `ShopifyImport`, `ReportIndex`, `AuditIndex`, `CommissionSettings`, `CommunityChat`, `CloserPerformance` (accès à toutes les routes - routes/web.php)

```mermaid
graph TB
    subgraph Admin["Cas d'utilisation Administrateur"]
        UC1[Créer un utilisateur]
        UC2[Modifier un utilisateur]
        UC3[Suspendre un utilisateur]
        UC4[Attribuer des rôles]
        UC5[Créer un client]
        UC6[Modifier un client]
        UC7[Attribuer des closeurs à un client]
        UC8[Créer une boutique]
        UC9[Configurer Shopify<br/>(URL + token sur Store)]
        UC10[Configurer Google Sheets<br/>(URL sur Store)]
        UC11[Activer/Désactiver une boutique]
        UC12[Associer produits à une boutique]
        UC13[Consulter audit complet]
        UC14[Exporter logs audit]
        UC15[Paramétrer commissions<br/>(Zelabs, closing, delivery)]
        UC16[Voir statistiques globales]
        UC17[Voir performances par pays]
        UC18[Voir performances des closeurs]
        UC19[Simuler commandes Shopify]
        UC20[Gérer les stocks<br/>(créer, modifier, mouvements)]
        UC21[Gérer les livraisons<br/>(affecter, suivre, mettre à jour)]
        UC22[Affecter un livreur via AccueilDelivery]
        UC23[Échanger via chat communautaire]
    end
    
    Administrator((Administrateur))
    
    Administrator --> UC1
    Administrator --> UC2
    Administrator --> UC3
    Administrator --> UC4
    Administrator --> UC5
    Administrator --> UC6
    Administrator --> UC7
    Administrator --> UC8
    Administrator --> UC9
    Administrator --> UC10
    Administrator --> UC11
    Administrator --> UC12
    Administrator --> UC13
    Administrator --> UC14
    Administrator --> UC15
    Administrator --> UC16
    Administrator --> UC17
    Administrator --> UC18
    Administrator --> UC19
    Administrator --> UC20
    Administrator --> UC21
    Administrator --> UC22
    Administrator --> UC23
    
    UC1 -.includes.-> UC4
    UC8 -.includes.-> UC9
    UC8 -.includes.-> UC10
    
    style Admin fill:#ffebee
```

---

## 4. DIAGRAMME DE CAS D'UTILISATION - AGENT DE CLOSING (Figure 4)

Routes accessibles: `orders` (admin,closing_agent,client,stock_manager,accueil), `products` (admin,stock_manager,closing_agent,client), `stocks` (admin,stock_manager,closing_agent,client), `closing-deliveries` (admin,closing_agent), `import` (admin,closing_agent,client), `reports` (admin,closing_agent,client), `community-chat` (admin,client,closing_agent,stock_manager), `dashboard` (toutes)

```mermaid
graph TB
    subgraph Closing["Cas d'utilisation Agent de Closing"]
        UC1[Consulter commandes assignées<br/>(OrderList)]
        UC2[Créer / modifier une commande]
        UC3[Appeler le client final<br/>(hors système)]
        UC4[Confirmer la commande]
        UC5[Refuser la commande]
        UC6[Mettre en attente]
        UC8[Gérer les produits<br/>(créer, modifier, supprimer)]
        UC9[Enregistrer entrée stock]
        UC10[Enregistrer sortie stock]
        UC11[Consulter stock disponible]
        UC12[Voir alertes stock bas]
        UC13[Affecter au livreur<br/>(ClosingAgentDelivery - statut: Expédiée)]
        UC14[Consulter livraisons en cours]
        UC15[Suivre ses livraisons assignées]
        UC16[Importer depuis Shopify]
        UC17[Importer depuis Google Sheets]
        UC18[Simuler commandes Shopify]
        UC19[Générer des rapports]
        UC20[Consulter le tableau de bord]
        UC21[Échanger via chat communautaire]
        note right of UC6
            NOTE : Agent Closing N'ACCÈDE PAS
            à StockOrderPreparation (route
            middleware: admin,stock_manager)
            → Le closer affecte le livreur
            directement via ClosingAgentDelivery
            (bypass de la préparation stock)
        end
    end
    
    ClosingAgent((Agent de Closing))
    
    ClosingAgent --> UC1
    ClosingAgent --> UC2
    ClosingAgent --> UC3
    ClosingAgent --> UC4
    ClosingAgent --> UC5
    ClosingAgent --> UC6
    ClosingAgent --> UC8
    ClosingAgent --> UC9
    ClosingAgent --> UC10
    ClosingAgent --> UC11
    ClosingAgent --> UC12
    ClosingAgent --> UC13
    ClosingAgent --> UC14
    ClosingAgent --> UC15
    ClosingAgent --> UC16
    ClosingAgent --> UC17
    ClosingAgent --> UC18
    ClosingAgent --> UC19
    ClosingAgent --> UC20
    ClosingAgent --> UC21
    
    UC3 -.extends.-> UC4
    UC3 -.extends.-> UC5
    UC3 -.extends.-> UC6
    
    style Closing fill:#e8f5e9
```

---

## 5. DIAGRAMME DE CAS D'UTILISATION - AGENT DE LIVRAISON (Figure 5)

**⚠️ IMPORTANT :** Le rôle `delivery_agent` existe UNIQUEMENT dans la base de données. Il n'a AUCUNE interface utilisateur et AUCUNE route d'accès à l'application.

```mermaid
graph TB
    subgraph SystemNote["RÔLE DELIVERY_AGENT - ENTITÉ BASE DE DONNÉES UNIQUEMENT"]
        DBEntity["Agent de Livraison<br/>(User.role = 'delivery_agent')<br/>EXISTE EN BASE DE DONNÉES"]
        
        AdminCreate["Créé par : Administrateur<br/>(UserList component)"]
        AssignedBy["Assigné aux livraisons par :<br/>→ Accueil (AccueilDelivery)<br/>→ Closing Agent (ClosingAgentDelivery)<br/>→ Admin (DeliveryList)"]
        
        NoInterface["❌ PAS D'INTERFACE<br/>❌ PAS DE ROUTE<br/>❌ PAS DE CONNEXION"]
        
        PhysicalWork["Travail PHYSIQUE uniquement :<br/>→ Réception du colis (hors système)<br/>→ Livraison au client final (hors système)<br/>→ Encaissement COD (hors système)"]
        
        StatusUpdated["Statuts mis à jour PAR :<br/>→ Accueil via DeliveryList<br/>→ Admin via DeliveryList<br/>→ Closing Agent via ClosingAgentDelivery"]
    end
    
    DBEntity --> AdminCreate
    DBEntity --> AssignedBy
    DBEntity --> NoInterface
    DBEntity --> PhysicalWork
    PhysicalWork --> StatusUpdated
    
    note right of DBEntity
        Le livreur est une PERSONNE RÉELLE
        qui reçoit physiquement les colis
        et les livre aux clients finaux.
        
        Son compte existe dans la table users
        (role='delivery_agent') pour traçabilité
        et affectation dans la table deliveries.
        
        Il ne se connecte JAMAIS à l'application.
    end note
    
    style SystemNote fill:#fff3e0
    style DBEntity fill:#ffccbc
    style NoInterface fill:#ef5350,color:#fff
    style PhysicalWork fill:#fff9c4
```

---

## 6. DIAGRAMME DE CAS D'UTILISATION - CLIENT (Figure 6)

Routes accessibles: `dashboard` (role:client), `products` (role:client), `stocks` (role:client), `stores` (role:client), `import` (role:client), `reports` (role:client), `community-chat` (role:client), `client/pending-association` (auth seulement, redirigé si client_id assigné)

```mermaid
graph TB
    subgraph ClientUC["Cas d'utilisation Client Marchand"]
        UC1[Consulter tableau de bord]
        UC2[Voir stock disponible]
        UC3[Voir stock restant]
        UC4[Voir revenus]
        UC5[Voir chiffre d'affaires]
        UC6[Voir taux de livraison]
        UC7[Suivre commandes reçues]
        UC8[Suivre commandes livrées]
        UC9[Suivre commandes rejetées]
        UC10[Créer une boutique]
        UC11[Modifier une boutique]
        UC12[Configurer Shopify / Google Sheets<br/>sur la boutique]
        UC13[Activer/Désactiver boutique]
        UC14[Associer produits à une boutique]
        UC15[Importer commandes depuis Shopify]
        UC16[Importer commandes depuis Google Sheets]
        UC17[Simuler commandes Shopify]
        UC18[Générer un rapport<br/>(période configurable)]
        UC19[Exporter rapport en PDF]
        UC20[Exporter rapport en Excel]
        UC21[Exporter rapport en CSV]
        UC22[Échanger avec l'équipe Zelabs]
        UC23[Consulter métriques partagées]
        UC24[Consulter alertes stock bas]
        UC25[Attendre association client<br/>(ClientPendingAssociation)]
    end
    
    ClientMarchand((Client Marchand))
    
    ClientMarchand --> UC1
    ClientMarchand --> UC2
    ClientMarchand --> UC3
    ClientMarchand --> UC4
    ClientMarchand --> UC5
    ClientMarchand --> UC6
    ClientMarchand --> UC7
    ClientMarchand --> UC8
    ClientMarchand --> UC9
    ClientMarchand --> UC10
    ClientMarchand --> UC11
    ClientMarchand --> UC12
    ClientMarchand --> UC13
    ClientMarchand --> UC14
    ClientMarchand --> UC15
    ClientMarchand --> UC16
    ClientMarchand --> UC17
    ClientMarchand --> UC18
    ClientMarchand --> UC19
    ClientMarchand --> UC20
    ClientMarchand --> UC21
    ClientMarchand --> UC22
    ClientMarchand --> UC23
    ClientMarchand --> UC24
    ClientMarchand --> UC25
    
    UC1 -.includes.-> UC2
    UC1 -.includes.-> UC3
    UC1 -.includes.-> UC4
    UC1 -.includes.-> UC5
    UC1 -.includes.-> UC6
    UC10 -.includes.-> UC12
    UC18 -.includes.-> UC19
    UC18 -.includes.-> UC20
    UC18 -.includes.-> UC21
    
    style ClientUC fill:#f3e5f5
```


---

## 6b. DIAGRAMME DE CAS D'UTILISATION - AGENT ACCUEIL (Figure 6b)

Routes accessibles: `dashboard` (redirect), `orders` (role:accueil), `deliveries` (role:accueil), `accueil-deliveries` (role:accueil), `closers-performance` (role:accueil)

```mermaid
graph TB
    subgraph AccueilUC["Cas d'utilisation Agent Accueil"]
        UC1[S'authentifier]
        UC2[Affecter un livreur à une commande<br/>(AccueilDelivery.assignOrderToAgent)]
        UC3[Remettre le colis au livreur<br/>(AccueilDelivery.handoverToDriver)]
        UC4[Consulter commandes confirmées<br/>(sans livreur)]
        UC5[Consulter commandes préparées<br/>(prêtes pour remise)]
        UC6[Consulter livraisons en cours<br/>(Statut: Expédiée/En livraison)]
        UC7[Voir performances des closeurs<br/>(CloserPerformance)]
        UC8[Consulter commandes<br/>via OrderList]
        UC9[Consulter livraisons<br/>via DeliveryList]
        UC10[Affecter un livreur existant<br/>(filtrer par agent)]
    end
    
    AccueilAgent((Agent Accueil))
    
    AccueilAgent --> UC1
    AccueilAgent --> UC2
    AccueilAgent --> UC3
    AccueilAgent --> UC4
    AccueilAgent --> UC5
    AccueilAgent --> UC6
    AccueilAgent --> UC7
    AccueilAgent --> UC8
    AccueilAgent --> UC9
    AccueilAgent --> UC10
    
    UC2 -.includes.-> UC10
    
    note right of AccueilAgent
        Note : L'agent Accueil n'a pas de
        tableau de bord dédié. Le composant
        Dashboard.php redirige automatiquement
        vers /accueil-deliveries (line 49-51).
    end
    
    note right of UC3
        BUG : handoverToDriver() utilise
        Delivery::STATUS_IN_TRANSIT
        - constante inexistante !
        Les statuts réels sont :
        PENDING, IN_PROGRESS,
        DELIVERED, RETURNED, FAILED
    end
    
    style AccueilUC fill:#e0f2f1
```

---

## 7. DIAGRAMME D'ACTIVITÉ - IMPORTATION ET TRAITEMENT D'UNE COMMANDE (Figure 7)

> **Services implémentés :** `ShopifyService.syncOrders()`, `GoogleSheetsService.syncFromSheet()`, `CsvImportService.import()` - tous utilisés par `ShopifyImport` (Livewire)

```mermaid
flowchart TD
    Start([Début]) --> ImportSource{Source d'import?}
    ImportSource -->|Shopify| ShopifySync[ShopifyService.syncOrders()<br/>via ShopifyImport Livewire]
    ImportSource -->|Google Sheets| GoogleSync[GoogleSheetsService.syncFromSheet()<br/>via ShopifyImport Livewire]
    ImportSource -->|CSV| CsvImport[CsvImportService.import()<br/>via ShopifyImport Livewire]
    
    ShopifySync --> CreateOrder[Créer Order + OrderItems<br/>(transaction DB)]
    GoogleSync --> CreateOrder
    CsvImport --> CreateOrder
    
    %% Stock deduction happens automatically via OrderItem::booted() created hook
    CreateOrder --> StockHook[Hook OrderItem::booted()->created()<br/>deduct stock + create StockMovement type=OUT]
    StockHook --> StockCheck{Stock suffisant?}
    StockCheck -->|Non| StockError[Exception: Stock insuffisant<br/>(LogicException)]
    StockError --> Rollback[ROLLBACK transaction]
    Rollback --> End1([Fin - Échec import])
    
    StockCheck -->|Oui| CreateMovement[StockMovement OUT créé<br/>(automatique via booted)]
    CreateMovement --> SetNew[Statut: Nouvelle<br/>+ assigned_closer_id auto]
    SetNew --> AssignCloser[Closer assigné<br/>(auto via closingAgents)]
    AssignCloser --> NotifyCloser[Notification au closer]
    
    NotifyCloser --> CloserView[Closer consulte commandes<br/>(OrderList ou ClosingAgentDelivery)]
    CloserView --> CallCustomer[Appeler client final<br/>(hors système)]
    CallCustomer --> CustomerResponse{Réponse client?}
    
    CustomerResponse -->|Refus| SetRefused[Statut: Refusée]
    SetRefused --> RestoreStock[OrderItem::booted()->deleted hook<br/>+ StockMovement type=IN]
    RestoreStock --> End2([Fin - Refusée])
    
    CustomerResponse -->|Pas de réponse| SetClosing[Statut: En cours de closing]
    SetClosing --> End3([Fin - En cours])
    
    CustomerResponse -->|Confirmation| SetConfirmed[Statut: Confirmée]
    SetConfirmed --> Choice{Qui prépare?}
    Choice -->|Stock Manager| StockPrep[StockOrderPreparation.markAsPrepared()<br/>notifie Accueil + crée StockMovement IN]
    StockPrep --> SetPrepared[Statut: Préparée]
    SetPrepared --> NotifyAccueil[Notification à l'Accueil]
    
    Choice -->|Closing Agent direct| DirectAssign[ClosingAgentDelivery.assignOrderToAgent()<br/>statut: Expédiée + Delivery créée]
    DirectAssign --> SetShippedDirect[Statut: Expédiée]
    
    NotifyAccueil --> AccueilAssign[AccueilDelivery.assignOrderToAgent()<br/>ou handoverToDriver()]
    AccueilAssign --> CreateDelivery[Créer Delivery<br/>(statut: En attente)]
    AccueilAssign --> SetShipped[Statut: Expédiée]
    
    %% BUG NOTE: AccueilDelivery::handoverToDriver() utilise Delivery::STATUS_IN_TRANSIT
    %% qui n'existe pas → cause une erreur PHP. Statuts réels : PENDING, IN_PROGRESS, DELIVERED, RETURNED, FAILED
    %% NOTE: L'Agent de livraison n'a plus d'interface - les mises à jour de statut
    %% sont faites par Accueil (handoverToDriver) ou Admin (DeliveryList)
    SetShipped --> AccueilUpdate[Accueil/Admin met à jour livraison<br/>(DeliveryList.updateDeliveryStatus ou handoverToDriver)]
    SetShippedDirect --> AccueilUpdate
    
    AccueilUpdate --> SetInTransit[Statut livraison: En cours<br/>Statut commande: En livraison]
    SetInTransit --> GoToCustomer[Se rendre chez le client<br/>(hors système)]
    GoToCustomer --> DeliveryAttempt{Remise possible?}
    
    DeliveryAttempt -->|Livré| SetDelivered[Statut cmd: Livrée<br/>Statut liv: Livrée + delivered_at + COD]
    SetDelivered --> RecordCOD[Enregistrer montant COD]
    RecordCOD --> CalcCom[Calculer commissions<br/>(closing, delivery, zelabs via Settings)]
    CalcCom --> AuditTrail[Journaliser via HasAuditTrail<br/>(AuditLog)]
    AuditTrail --> End4([Fin - Livraison réussie])
    
    DeliveryAttempt -->|Client absent| SetFailed[Statut liv: Échouée<br/>Statut cmd: Échec de livraison]
    SetFailed --> RecordReason[Enregistrer failed_reason obligatoire]
    RecordReason --> End5([Fin - Échec])
    
    DeliveryAttempt -->|Refus client| SetReturned[Statut liv: Retournée<br/>Statut cmd: Retournée + returned_at]
    SetReturned --> End6([Fin - Retour])
    
    style Start fill:#4caf50
    style End1 fill:#f44336
    style End2 fill:#f44336
    style End3 fill:#ff9800
    style End4 fill:#4caf50
    style End5 fill:#f44336
    style End6 fill:#ff9800
    style StockHook fill:#bbdefb
    style AuditTrail fill:#bbdefb
```

---

## 8. DIAGRAMME DE SÉQUENCE - AUTHIFICATION (Figure 8)

> **Middleware chain** (bootstrap/app.php:14-23) : `SecurityHeaders` + `CheckClientAssociation` s'appliquent globalement à toutes les routes web. `CheckRole` (alias `role`) est appliqué route par route via `->middleware('role:...')`.

```mermaid
sequenceDiagram
    autonumber
    actor User as Utilisateur
    participant Browser as Navigateur
    participant AuthCtrl as AuthController
    participant SecurityMW as SecurityHeaders (global web)
    participant ClientAssocMW as CheckClientAssociation (global web)
    participant CheckRoleMW as CheckRole (route: role:...)
    participant Dashboard as Dashboard Component
    participant DB as Base de Données (MySQL dev / PostgreSQL prod)
    participant Session as Gestionnaire Session
    
    User->>Browser: Accès à /login
    Browser->>AuthCtrl: GET /login
    AuthCtrl-->>Browser: Afficher formulaire de connexion
    Browser-->>User: Formulaire connexion
    
    User->>Browser: Saisir email + mot de passe
    User->>Browser: Cliquer "Se connecter"
    Browser->>AuthCtrl: POST /login (credentials)
    
    AuthCtrl->>DB: SELECT * FROM users WHERE email=?
    
    alt Identifiants valides
        DB-->>AuthCtrl: User trouvé
        AuthCtrl->>AuthCtrl: Vérifier password_hash
        
        alt Compte actif (status = 'active')
            AuthCtrl->>Session: Créer session utilisateur
            Session-->>AuthCtrl: Session créée
            AuthCtrl-->>Browser: Redirection vers /dashboard
            Browser->>SecurityMW: GET /dashboard
            SecurityMW->>ClientAssocMW: Vérifier auth + client association
            
            alt Client sans client_id
                ClientAssocMW-->>Browser: Redirection vers /client/pending-association
                Browser-->>User: Page "Compte en attente d'association"
            else Autres rôles (admin, accueil, closing, stock, delivery)
                ClientAssocMW->>CheckRoleMW: Vérifier rôle (middleware route:role:...)
                CheckRoleMW->>CheckRoleMW: Rôle autorisé ?
                CheckRoleMW-->>Dashboard: Autorisé
                
                alt Rôle = Accueil
                    Dashboard->>Dashboard: isAccueil() = true → redirect
                    Dashboard-->>Browser: Redirection vers /accueil-deliveries
                    Browser->>Browser: Aucun dashboard affiché
                else Rôle = Client
                    Dashboard->>DB: Récupérer données client (Commandes, Stock, Revenue)
                    DB-->>Dashboard: Données client
                    Dashboard-->>Browser: Vue dashboard-client
                else Rôle = Admin / Closing / Delivery / StockMgr
                    Dashboard->>DB: Récupérer données globales (stats, performances)
                    DB-->>Dashboard: Données dashboard
                    Dashboard-->>Browser: Vue dashboard personnalisée
                end
        end
        else Compte suspendu/inactif
            AuthCtrl-->>Browser: Erreur: Compte suspendu
            Browser-->>User: Message erreur
        end
        
    else Identifiants invalides
        DB-->>AuthCtrl: User non trouvé ou password incorrect
        AuthCtrl-->>Browser: Erreur: Identifiants invalides
        Browser-->>User: Message erreur + formulaire
    end
    
    alt Mot de passe oublié
        User->>Browser: Cliquer "Mot de passe oublié"
        Browser->>AuthCtrl: GET /forgot-password
        AuthCtrl-->>Browser: Formulaire email
        User->>Browser: Saisir email
        Browser->>AuthCtrl: POST /forgot-password
        AuthCtrl->>DB: Créer token réinitialisation
        AuthCtrl->>AuthCtrl: Envoyer email avec lien
        AuthCtrl-->>Browser: Message: Email envoyé
        Browser-->>User: Confirmation
    end

```

**Note sur le système de notifications :** Le composant `NotificationBell` (livewire) utilise les méthodes `auth()->user()->unreadNotifications()` et `->notifications()` fournies par le trait Laravel `Notifiable`. La table `notifications` (migration `2026_06_12`) suit le schéma standard Laravel avec `morphs('notifiable')`. Cependant, le modèle `App\Models\Notification` définit des colonnes personnalisées (`user_id`, `title`, `message`) qui ne correspondent pas au schéma réel de la table - incohérence à corriger.

---

## 9. DIAGRAMME DE SÉQUENCE - IMPORTATION ET AFFECTATION D'UNE COMMANDE (Figure 9)

> **Service implémenté :** `ShopifyService` (non `ShopifySyncService`). La synchronisation Shopify utilise `ShopifyService.syncOrders()` qui parcourt les stores actifs avec `shopify_shop_url` et `shopify_access_token`.
> **Bug noté :** `AccueilDelivery::handoverToDriver()` ligne 78 utilise `Delivery::STATUS_IN_TRANSIT` - constante inexistante. Statuts réels: PENDING, IN_PROGRESS, DELIVERED, RETURNED, FAILED.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin/Closer
    participant Livewire as ShopifyImport Component
    participant ShopifySvc as ShopifyService
    participant ShopifyAPI as API Shopify
    participant OrderModel as Order Model
    participant OrderItemModel as OrderItem Model
    participant StockModel as Stock Model
    participant MovementModel as StockMovement Model
    participant AuditModel as AuditLog Model
    participant DB as Base de Données (MySQL dev / PostgreSQL prod)
    
    rect rgb(200, 230, 255)
        Note over Admin,DB: Phase 1: Import depuis Shopify (ShopifyService.syncOrders)
        Admin->>Livewire: Cliquer "Synchroniser Shopify"
        Livewire->>ShopifySvc: syncOrders(store)
        ShopifySvc->>DB: SELECT * FROM stores WHERE shopify_shop_url IS NOT NULL AND shopify_access_token IS NOT NULL
        DB-->>ShopifySvc: Liste stores actives
        
        loop Pour chaque Store active
            ShopifySvc->>ShopifyAPI: GET /admin/api/2024-01/orders.json<br/>(X-Shopify-Access-Token)
            ShopifyAPI-->>ShopifySvc: Données commandes JSON
            
            loop Pour chaque commande Shopify
                ShopifySvc->>OrderModel: Créer Order
                OrderModel->>DB: INSERT INTO orders (...)
                DB-->>OrderModel: order_id
                
                loop Pour chaque line item de la commande
                    OrderModel->>OrderItemModel: Créer OrderItem
                    activate OrderItemModel
                    Note over OrderItemModel: Hook booted()->created()
                    OrderItemModel->>StockModel: Vérifier stock disponible
                    StockModel->>DB: SELECT quantity FROM stocks WHERE product_id=?
                    DB-->>StockModel: quantity actuelle
                    
                    alt Stock suffisant
                        StockModel->>StockModel: removeQuantity(quantity)
                        StockModel->>DB: UPDATE stocks SET quantity = quantity - ?
                        OrderItemModel->>MovementModel: Créer StockMovement
                        MovementModel->>DB: INSERT INTO stock_movements (type='out', reference_type='App\Models\Order', ...)
                        DB-->>MovementModel: movement_id
                        MovementModel-->>OrderItemModel: Mouvement créé
                        deactivate OrderItemModel
                        OrderItemModel->>DB: INSERT INTO order_items (...)
                        DB-->>OrderItemModel: order_item_id
                    else Stock insuffisant
                        StockModel-->>OrderItemModel: Exception: Stock insuffisant
                        OrderItemModel-->>OrderModel: Erreur
                        OrderModel->>DB: ROLLBACK transaction
                    end
                end
                
                OrderModel->>DB: UPDATE orders SET status='Nouvelle'
                OrderModel->>AuditModel: Journaliser création
                AuditModel->>DB: INSERT INTO audit_logs (action='create', auditable_type='Order', ...)
            end
        end
        
        ShopifySvc-->>Livewire: Import terminé (X commandes)
        Livewire-->>Admin: Afficher résultat import
    end
    
    rect rgb(200, 255, 230)
        Note over Admin,DB: Phase 2: Closing de la commande (OrderList)
        Admin->>Livewire: Consulter liste commandes (status='Nouvelle')
        Livewire->>DB: SELECT * FROM orders WHERE status='Nouvelle'
        DB-->>Livewire: Liste commandes
        Livewire-->>Admin: Afficher commandes
        
        Admin->>Livewire: Sélectionner commande
        Admin->>Admin: Appeler client final (hors système)
        Admin->>Livewire: Cliquer "Confirmer"
        Livewire->>OrderModel: Mettre à jour statut
        OrderModel->>AuditModel: Journaliser AVANT modification
        AuditModel->>DB: INSERT audit_logs (old_values='Nouvelle', action='update')
        OrderModel->>DB: UPDATE orders SET status='Confirmée'
        OrderModel->>AuditModel: Journaliser APRÈS modification
        AuditModel->>DB: INSERT audit_logs (new_values='Confirmée')
        OrderModel-->>Livewire: Commande confirmée
        Livewire-->>Admin: Message succès
    end
    
    rect rgb(255, 240, 200)
        Note over Admin,DB: Phase 3: Préparation et affectation livraison
        Admin->>Livewire: Aller sur "Préparation des commandes"
        Livewire->>DB: SELECT * FROM orders WHERE status='Confirmée'
        DB-->>Livewire: Liste commandes à préparer
        Admin->>Livewire: Marquer commande comme préparée
        Livewire->>OrderModel: UPDATE status='Préparée'
        OrderModel->>DB: UPDATE orders SET status='Préparée'
        
        Admin->>Livewire: Affecter agent de livraison
        Livewire->>OrderModel: Créer Delivery
        OrderModel->>DB: INSERT INTO deliveries (order_id=?, delivery_agent_id=?, status='En attente')
        DB-->>OrderModel: delivery_id
        OrderModel->>DB: UPDATE orders SET status='Expédiée', assigned_delivery_id=?
        OrderModel->>AuditModel: Journaliser affectation
        AuditModel->>DB: INSERT audit_logs (...)
        OrderModel-->>Livewire: Livraison créée et affectée
        Livewire-->>Admin: Confirmation
    end
    
    rect rgb(255, 230, 230)
        Note over Admin,DB: Phase 4: Livraison finale
        Note over Admin,DB: Agent de livraison = entité BDD<br/>pas d'interface - Accueil/Admin gèrent les stats
        Accueil->>Livewire: Consulter /deliveries (DeliveryList)
        Livewire->>DB: SELECT * FROM deliveries WHERE status!='Livrée'
        DB-->>Livewire: Liste livraisons
        Livewire-->>Accueil: Afficher livraisons
        
        Accueil->>Livewire: Mettre statut "En livraison"
        Livewire->>DB: UPDATE deliveries SET status='En cours'
        Accueil->>DB: UPDATE orders SET status='En livraison'
        Accueil->>Acc: Se rendre chez client (hors système)
        Accueil->>Livewire: Marquer "Livrée" + saisir montant COD
        Livewire->>DB: UPDATE deliveries SET status='Livrée', cod_amount_collected=?, delivered_at=NOW()
        Livewire->>DB: UPDATE orders SET status='Livrée'
        Livewire->>AuditModel: Journaliser livraison
        AuditModel->>DB: INSERT audit_logs (...)
        Livewire-->>Accueil: Livraison validée
    end
```


---

## 10. DIAGRAMME DE CONTEXTE (Figure 10)

> **Services métier (7) :** `ShopifyService`, `ShopifySyncService`, `GoogleSheetService` (append via Google API), `GoogleSheetsService` (sync via HTTP API), `GoogleSheetImportService` (CSV export import), `CsvImportService`, `ReportService`

```mermaid
graph TB
    subgraph Externe["Systèmes Externes"]
        Shopify[("API Shopify<br/>v2024-01")]
        GoogleSheets[("Google Sheets API<br/>v4")]
        CSV[("Fichiers CSV<br/>Upload via ShopifyImport")]
        Gmail[("Email SMTP<br/>Pour demandes association")]
    end
    
    subgraph ZLMS["Système ZLMS"]
        direction TB
        WebApp["Application Web<br/>Laravel 13.15 + Livewire 3.6<br/>+ 22 Composants"]
        Database[("Base de données<br/>MySQL 8.0 (dev) / PostgreSQL 16 (prod)<br/>13 tables + 2 pivots")]
        Services["7 Services Métier<br/>(ShopifyService, ShopifySyncService,<br/>GoogleSheetService, GoogleSheetsService,<br/>GoogleSheetImportService,<br/>CsvImportService, ReportService)"]
        Middleware["Middleware Sécurité<br/>SecurityHeaders (global web)<br/>CheckClientAssociation (global web)<br/>CheckRole (route: role:...)]
        AuditSystem["Système d'Audit<br/>(HasAuditTrail trait)"]
    end
    
    subgraph Acteurs["Acteurs Internes (Équipe Zelabs)"]
        Admin((Administrateur))
        Accueil((Agent Accueil))
        StockMgr((Stock Manager))
        Closer((Agent Closing))
    end
    
    subgraph ActeursDB["Acteurs Base (pas d'interface)"]
        Delivery((Agent Livraison<br/>Base de données uniquement))
    end
    
    subgraph ActeursExt["Acteurs Externes"]
        Client((Client Marchand))
        CustomerFinal[Client Final<br/>Hors système]
    end
    
    %% Flux externes vers ZLMS
    Shopify -->|"GET /admin/api/2024-01/orders.json<br/>GET /products.json<br/>(X-Shopify-Access-Token)"| Services
    GoogleSheets -->|"GET /values/{range}<br/>(API Key - GoogleSheetsService)"| Services
    CSV -->|"Upload via ShopifyImport Component"| WebApp
    Gmail <-->|"Email notification<br/>(ClientPendingAssociation)"| WebApp
    
    %% Flux acteurs internes
    Admin -->|HTTPS| WebApp
    Accueil -->|HTTPS<br/>(redirigé de /dashboard vers<br/>/accueil-deliveries)| WebApp
    StockMgr -->|HTTPS| WebApp
    Closer -->|HTTPS| WebApp
    
    %% Delivery Agent - no web interface (database-only role)
    %% Physically delivers packages, but Accueil/Admin manage all status updates
    Delivery -.->|"Livraison physique<br/>(Hors système)"| CustomerFinal
    
    %% Flux acteurs externes
    Client -->|"HTTPS<br/>(Dashboard, Import,<br/>Chat, Boutiques, Rapports,<br/>Attente association)"| WebApp
    Closer -.->|"Appel téléphonique<br/>(Hors système)"| CustomerFinal
    
    %% Flux internes ZLMS
    WebApp <-->|"Requêtes SQL"| Database
    WebApp -->|"Injection dépendances"| Services
    WebApp -->|"SecurityHeaders + CheckRole + CheckClientAssociation"| Middleware
    WebApp -->|"Journalisation events"| AuditSystem
    Services <-->|"CRUD + transactions"| Database
    Services -->|"HTTP client"| Shopify
    Services -->|"HTTP client| GoogleSheets
    Services -->|"CSV parsing"| WebApp
    AuditSystem -->|"INSERT logs"| Database
    
    %% Flux sortants (notifications)
    %% NOTE: NotificationBell utilise Notifiable trait (morphs), mais App\Models\Notification
    %% utilise user_id directement → incohérence schéma table vs modèle
    WebApp -.->|"Notifications in-app<br/>(NotificationBell + Notifiable trait<br/>sur table notifications morphs)"| Admin
    WebApp -.->|"Notifications in-app<br/>+ Email"| Client
    WebApp -.->|"Notifications in-app"| Accueil
    WebApp -.->|"Notifications in-app"| StockMgr
    WebApp -.->|"Notifications in-app"| Closer
    
    style ZLMS fill:#e3f2fd
    style Externe fill:#fff3e0
    style Acteurs fill:#e8f5e9
    style ActeursExt fill:#f3e5f5
    style ActeursDB fill:#fafafa
```

---

## 11. DIAGRAMME DE DÉPLOIEMENT (Figure 11)

```mermaid
graph TB
    subgraph Internet["Internet"]
        UserBrowser["Navigateur Client<br/>Chrome/Firefox/Edge<br/>HTML5 + JavaScript"]
    end
    
    subgraph ServerInfra["Infrastructure Serveur - VPS Ubuntu 22.04"]
        subgraph WebServer["Serveur Web (Nginx)"]
            Nginx["Nginx 1.24+<br/>Port: 443 (HTTPS)<br/>TLS 1.3<br/>Let's Encrypt"]
        end
        
        subgraph AppServer["Serveur Application"]
            PHP["PHP-FPM 8.3.30<br/>Pool: 10-20 workers"]
            Laravel["Laravel 13.15.0<br/>+ Livewire 3.6.4<br/>+ 22 Composants"]
            Services["7 Services Métier<br/>(ShopifyService, ShopifySyncService,<br/>GoogleSheetService, GoogleSheetsService,<br/>GoogleSheetImportService,<br/>CsvImportService, ReportService)"]
            Middleware["Middleware:<br/>CheckRole (alias 'role')<br/>SecurityHeaders (global)<br/>CheckClientAssociation (global)"]
        end
        
        subgraph DBServer["Serveur Base de Données"]
            MySQL["MySQL 8.0 (dev)<br/>PostgreSQL 16 (prod)<br/>Port: 3306 / 5432<br/>Connexion SSL"]
            DBData[("BDD: zlms<br/>13 tables + 2 pivots<br/>7 tables système Laravel")]
        end
        
        subgraph CacheServer["Serveur Cache (Optionnel)"]
            Redis["Redis 7.x<br/>Port: 6379"]
        end
        
        subgraph Storage["Stockage Fichiers"]
            FileSystem["Système de fichiers<br/>/storage/app"]
            Attachments["Pièces jointes chat<br/>(10 Mo max)"]
            Reports["Rapports PDF/Excel"]
            Logs["Logs Laravel"]
        end
    end
    
    subgraph ExternalAPI["APIs Externes"]
        ShopifyAPI["API Shopify<br/>HTTPS Port 443"]
        GoogleAPI["Google Sheets API<br/>HTTPS Port 443"]
    end
    
    %% Connexions
    UserBrowser -->|"HTTPS (443)<br/>TLS 1.3"| Nginx
    Nginx -->|"FastCGI<br/>Unix Socket"| PHP
    PHP <-->|"Appels internes"| Laravel
    Laravel <-->|"Injection dépendances"| Services
    Laravel <-->|"Filtrage requêtes"| Middleware
    Laravel <-->|"TCP/3306 (MySQL) ou TCP/5432 (PostgreSQL)<br/>SSL"| MySQL
    MySQL <-->|"I/O"| DBData
    Laravel <-->|"TCP/6379<br/>(optionnel)"| Redis
    Laravel <-->|"I/O fichiers"| FileSystem
    FileSystem -->|"Stockage"| Attachments
    FileSystem -->|"Génération"| Reports
    FileSystem -->|"Écriture"| Logs
    
    Services -->|"HTTPS GET<br/>Read-only"| ShopifyAPI
    Services -->|"HTTPS GET<br/>OAuth 2.0"| GoogleAPI
    
    %% Annotations
    Nginx -.->|"Certificat SSL"| UserBrowser
    PHP -.->|"Sessions"| Redis
    Laravel -.->|"Cache queries"| Redis
    
    style ServerInfra fill:#e3f2fd
    style Internet fill:#fff3e0
    style ExternalAPI fill:#f3e5f5
    style WebServer fill:#c8e6c9
    style AppServer fill:#fff9c4
    style DBServer fill:#ffccbc
    style CacheServer fill:#d1c4e9
    style Storage fill:#b2dfdb
```

---

## 12. DIAGRAMME D'ÉTAT - CYCLE DE VIE D'UNE COMMANDE (Figure 12)

```mermaid
stateDiagram-v2
    [*] --> Nouvelle: Import Shopify/Google Sheets/CSV
    
    Nouvelle --> EnAttente: Mise en file
    Nouvelle --> EnCoursClosing: Agent sélectionne
    
    EnAttente --> EnCoursClosing: Agent prend en charge
    
    EnCoursClosing --> Confirmée: Client confirme
    EnCoursClosing --> Refusée: Client refuse
    EnCoursClosing --> EnAttente: Pas de réponse
    EnCoursClosing --> Annulée: Annulation admin
    
    Confirmée --> Préparée: Stock Manager prépare
    
    %% DEUX chemins possibles vers Expédiée:
    %% 1. Via Accueil (AccueilDelivery) pour les commandes préparées
    Préparée --> Expédiée: Accueil affecte livreur
    
    %% 2. Directement via ClosingAgentDelivery (bypass StockOrderPreparation)
    Confirmée --> Expédiée: Closing Agent affecte livreur
    
    %% Agent de livraison n'a plus d'interface - statut géré par Accueil/Admin
    Expédiée --> EnLivraison: Accueil/Admin met à jour<br/>(handoverToDriver / DeliveryList)
    
    EnLivraison --> Livrée: Remise réussie
    EnLivraison --> ÉchecLivraison: Client absent
    EnLivraison --> Détournée: Anomalie signalée
    
    ÉchecLivraison --> Retournée: Retour au stock
    
    %% États terminaux
    Livrée --> [*]: Commande terminée
    Refusée --> [*]: Commande terminée
    Annulée --> [*]: Commande terminée
    Retournée --> [*]: Commande terminée
    Détournée --> [*]: Incident clos
    ÉchecLivraison --> [*]: Commande terminée
    
    note right of Nouvelle
        Stock déduit automatiquement
        via OrderItem::booted()->created()
        + StockMovement type=OUT créé
    end note
    
    note right of Refusée
        Stock restitué automatiquement
        via OrderItem::booted()->deleted()
        (si order_items supprimés)
    end note
    
    note right of Livrée
        - delivered_at = NOW()
        - cod_amount_collected renseigné
        - Commission affichée dans
          Dashboard ($settings)
    end note
    
    note right of EnLivraison
        - delivery.status = 'En cours'
        - order.status = 'En livraison'
    end note
```

---

## 13. DIAGRAMME D'ÉTAT - CYCLE DE VIE D'UNE LIVRAISON (Figure 13)

```mermaid
stateDiagram-v2
    [*] --> EnAttente: Création Delivery
    (order_status: Expédiée)
    
    EnAttente --> EnCours: Agent accepte<br/>ou Accueil handover
    EnCours --> Livrée: Remise réussie<br/>+ delivered_at + COD
    EnCours --> Échouée: Échec de livraison<br/>+ failed_reason obligatoire
    EnCours --> Retournée: Client refuse<br/>+ returned_at
    
    Échouée --> EnCours: Nouvelle tentative
    Échouée --> Retournée: Abandon définitif
    
    Livrée --> [*]: Livraison terminée
    Retournée --> [*]: Livraison terminée
    Échouée --> [*]: Livraison échouée
    
    note right of EnAttente
        - status = 'En attente'
        - order.status = 'Expédiée'
        - delivery_agent_id défini
        - shipping_fee renseigné
    end note
    
    note right of EnCours
        - status = 'En cours'
        - order.status = 'En livraison'
        - Agent en route vers le client
    end note
    
    note right of Livrée
        - delivered_at = NOW()
        - cod_amount_collected renseigné
        - Order.status = 'Livrée'
        - Stock décrémenté (via DeliveryList)
    end note
    
    note right of Échouée
        - failed_reason OBLIGATOIRE
        - Order.status = 'Échec de livraison'
        - Pas de notification automatique<br/>(correctif à prévoir)
    end note
    
    note right of Retournée
        - returned_at = NOW()
        - Order.status = 'Retournée'
        - Stock peut être restitué
    end note
```

---

## 14. DIAGRAMME DE FLUX DE DONNÉES (DFD Niveau 1 - Figure 14)

```mermaid
graph LR
    subgraph Externes["Entités Externes"]
        ShopifyExt[Shopify]
        GoogleExt[Google Sheets]
        ClientExt[Client Marchand]
        EquipeExt[Équipe Zelabs]
    end
    
    subgraph Processus["Processus"]
        P1["1.0<br/>Import<br/>Commandes"]
        P2["2.0<br/>Closing<br/>Commandes"]
        P3["3.0<br/>Gestion<br/>Stocks"]
        P4["4.0<br/>Livraison"]
        P5["5.0<br/>Génération<br/>Rapports"]
        P6["6.0<br/>Messagerie<br/>Chat"]
    end
    
    subgraph Stockage["Stockage de Données"]
        D1[("D1: Orders")]
        D2[("D2: Stocks")]
        D3[("D3: Deliveries")]
        D4[("D4: AuditLogs")]
        D5[("D5: Messages")]
    end
    
    %% Flux externes vers processus
    ShopifyExt -->|"Données commandes JSON"| P1
    GoogleExt -->|"Lignes Google Sheet"| P1
    ClientExt -->|"Fichier CSV"| P1
    ClientExt -->|"Demande rapport"| P5
    ClientExt -->|"Messages"| P6
    EquipeExt -->|"Confirmation closing"| P2
    EquipeExt -->|"Mouvements stock"| P3
    EquipeExt -->|"Statuts livraison"| P4
    EquipeExt -->|"Messages + métriques"| P6
    
    %% Flux processus vers stockage
    P1 -->|"Nouvelle commande"| D1
    P1 -->|"Déduction stock"| D2
    P1 -->|"Log import"| D4
    P2 -->|"Mise à jour statut"| D1
    P2 -->|"Log closing"| D4
    P3 -->|"Mouvements IN/OUT"| D2
    P3 -->|"Log mouvements"| D4
    P4 -->|"Création livraison"| D3
    P4 -->|"Mise à jour livraison"| D3
    P4 -->|"Log livraison"| D4
    P6 -->|"Enregistrer message"| D5
    
    %% Flux stockage vers processus
    D1 -->|"Commandes à traiter"| P2
    D1 -->|"Commandes confirmées"| P4
    D2 -->|"Stock disponible"| P1
    D2 -->|"Stock actuel"| P5
    D1 -->|"Données commandes"| P5
    D3 -->|"Données livraisons"| P5
    D4 -->|"Historique audit"| P5
    D5 -->|"Historique messages"| P6
    
    %% Flux processus vers externes
    P5 -->|"Rapport PDF/Excel"| ClientExt
    P5 -->|"Dashboard en temps réel"| ClientExt
    P6 -->|"Messages + métriques"| ClientExt
    P6 -->|"Messages"| EquipeExt
    P2 -->|"Notifications"| EquipeExt
    P4 -->|"Notifications"| EquipeExt
    
    style Externes fill:#fff3e0
    style Processus fill:#e3f2fd
    style Stockage fill:#f3e5f5
```

---

## 15. DIAGRAMME COMPOSANTS - ARCHITECTURE LOGICIELLE (Figure 15)

```mermaid
graph TB
    subgraph Presentation["Couche Présentation"]
        Blade["Templates Blade<br/>Views + Layouts"]
        Livewire["22 Composants Livewire<br/>(Dashboard, OrderList, AccueilDelivery,<br/>ClosingAgentDelivery, StockOrderPreparation,<br/>DeliveryList, etc.)"]
        Assets["Assets Frontend<br/>Tailwind CSS + Alpine.js"]
    end
    
    subgraph Application["Couche Application"]
        Controllers["Controllers<br/>(Auth)"]
        MiddlewareLayer["Middleware<br/>CheckRole (alias) | SecurityHeaders (global)<br/>CheckClientAssociation (global)"]
        FormRequests["Form Requests / Validation<br/>(Livewire rules)"]
    end
    
    subgraph Domain["Couche Domaine"]
        Models["13 Modèles Eloquent<br/>User, Order, Delivery, Client,<br/>Store, Product, Stock,<br/>StockMovement, OrderItem, AuditLog,<br/>Setting, Notification,<br/>CommunityMessage"]
        Traits["Traits<br/>HasAuditTrail (Order, Client, Product,<br/>Stock, User, Delivery, Notification)"]
        Services["7 Services Métier<br/>ShopifyService, ShopifySyncService,<br/>GoogleSheetService, GoogleSheetsService,<br/>GoogleSheetImportService, CsvImportService,<br/>ReportService"]
    end
    
    subgraph Infrastructure["Couche Infrastructure"]
        EloquentORM["Eloquent ORM"]
        Database["MySQL 8.0 (dev)<br/>PostgreSQL 16 (prod)"]
        Cache["Cache (File)<br/>Redis (optionnel)"]
        Storage["Storage (Fichiers)<br/>/storage/app"]
        ExternalAPIs["APIs Externes<br/>Shopify, Google"]
    end
    
    %% Relations entre couches
    Livewire -->|"Appels méthodes"| Controllers
    Livewire -->|"Binding données"| Models
    Controllers -->|"Filtrage"| MiddlewareLayer
    Controllers -->|"Validation"| FormRequests
    Controllers -->|"Logique métier"| Services
    Models -->|"Utilise"| Traits
    Models <-->|"ORM"| EloquentORM
    Services <-->|"ORM"| EloquentORM
    Services -->|"HTTP Clients"| ExternalAPIs
    EloquentORM <-->|"Requêtes SQL"| Database
    Services -->|"Cache données"| Cache
    Services -->|"I/O fichiers"| Storage
    Traits -->|"Audit logs"| Database
    
    %% Relations internes
    Blade -->|"Inclut"| Livewire
    Blade -->|"Assets"| Assets
    
    style Presentation fill:#c8e6c9
    style Application fill:#fff9c4
    style Domain fill:#ffccbc
    style Infrastructure fill:#d1c4e9
```

---

## 16. DIAGRAMME D'ARCHITECTURE SYSTÈME COMPLET (Figure 16)

```mermaid
graph TB
    subgraph Client["Navigateur Client"]
        Browser["Interface Utilisateur<br/>HTML5 + CSS3 + JavaScript<br/>Livewire (réactivité)"]
    end
    
    subgraph LoadBalancer["Load Balancer (Optionnel)"]
        LB["Nginx / HAProxy<br/>Distribution de charge"]
    end
    
    subgraph AppServers["Serveurs Application (Scalable)"]
        App1["App Server 1<br/>Laravel 13 + PHP 8.3"]
        App2["App Server 2<br/>Laravel 13 + PHP 8.3"]
    end
    
    subgraph Middleware["Couche Middleware"]
         Auth["Authentification<br/>Session-based (AuthGuard)<br/>+ Email verification"]
         RBAC["Contrôle d'accès<br/>CheckRole (route: 'role:...')<br/>CheckClientAssociation (global)"]
         Security["Sécurité<br/>SecurityHeaders (global web)"]
    end
    
    subgraph BusinessLogic["Logique Métier"]
        Services["Services<br/>7 services métier<br/>(ShopifyService, ShopifySyncService,<br/>GoogleSheetService, GoogleSheetsService,<br/>GoogleSheetImportService, ReportService)"]
        Models["Modèles<br/>13 entités Eloquent"]
        Jobs["Jobs/Queues<br/>Tâches asynchrones"]
    end
    
    subgraph DataLayer["Couche Données"]
        DBMS[("MySQL 8.0 (dev)<br/>PostgreSQL 16 (prod)<br/>Base principale")]
        Redis[("Redis<br/>Cache + Sessions")]
    end
    
    subgraph ExternalSystems["Systèmes Externes"]
        Shopify["API Shopify"]
        Google["Google Sheets API"]
    end
    
    subgraph Monitoring["Surveillance"]
        Logs["Logs Laravel<br/>storage/logs"]
        Sentry["Sentry<br/>Monitoring erreurs"]
    end
    
    Browser <-->|HTTPS| LB
    LB <-->|HTTP| App1
    LB <-->|HTTP| App2
    App1 <-->|Middleware| Middleware
    App2 <-->|Middleware| Middleware
    Middleware <-->|Business Logic| BusinessLogic
    BusinessLogic <-->|ORM| DataLayer
    Services <-->|HTTP| ExternalSystems
    App1 -.->|Logs| Monitoring
    App2 -.->|Logs| Monitoring
    
    style Client fill:#e1f5ff
    style AppServers fill:#fff9c4
    style BusinessLogic fill:#ffccbc
    style DataLayer fill:#d1c4e9
    style ExternalSystems fill:#f3e5f5
    style Monitoring fill:#c8e6c9
```

---

## 📌 NOTES D'UTILISATION

### Comment visualiser ces diagrammes ?

1. **Dans VS Code** : Installez l'extension "Mermaid Preview"
2. **En ligne** : Copiez-collez le code sur https://mermaid.live
3. **Dans GitHub/GitLab** : Les fichiers .md avec Mermaid sont rendus automatiquement
4. **Pour Word** : Exportez en PNG depuis mermaid.live puis insérez l'image

### Comment exporter pour Word ?

1. Allez sur https://mermaid.live
2. Collez le code Mermaid
3. Cliquez sur "Actions" → "Export PNG" ou "Export SVG"
4. Insérez l'image dans votre document Word

### Personnalisation des couleurs

Les couleurs utilisées dans les diagrammes suivent la charte :
- Bleu (#e3f2fd) : Système principal / infrastructure
- Vert (#e8f5e9) : Acteurs internes Zelabs
- Vert clair (#e0f2f1) : Agent Accueil (dashboard redirigé)
- Orange (#fff3e0) : Systèmes externes
- Violet (#f3e5f5) : Acteurs externes/clients
- Jaune (#fff9c4) : Services métier
- Bleu clair (#bbdefb) : Événements automatiques (hooks, stock)
- Rouge/Orange : États d'erreur/attente
- Vert : États de succès

Vous pouvez modifier les couleurs en changeant les valeurs dans les lignes `style`.

---

## ✅ LISTE DE VÉRIFICATION

### Diagrammes UML (17 diagrammes)

- [x] Diagramme de classes (Figure 1) - 13 modèles + Client/Store relation corrigée (shopify_* déplacé du Client vers Store)
- [x] Diagramme de cas d'utilisation - Système (Figure 2) - 5 acteurs UI + 1 rôle BDD (delivery_agent sans interface)
- [x] Diagramme de cas d'utilisation - Administrateur (Figure 3) - 23 use cases (accès complet)
- [x] Diagramme de cas d'utilisation - Agent de Closing (Figure 4) - 20 use cases + note exclusion stock-préparation
- [x] Diagramme de cas d'utilisation - Agent de Livraison (Figure 5) - INTERFACE RETIRÉE (rôle base de données uniquement)
- [x] Diagramme de cas d'utilisation - Client Marchand (Figure 6) - 25 use cases
- [x] Diagramme de cas d'utilisation - Agent Accueil (Figure 6b) - 10 use cases
- [x] Diagramme d'activité - Import et traitement (Figure 7) - services corrigés + bug noté + flux livraison mis à jour (Accueil/Admin gèrent les stats)
- [x] Diagramme de séquence - Authentification (Figure 8) - middleware global + route middleware + livreur retiré de Phase 4
- [x] Diagramme de séquence - Import et affectation (Figure 9) - ShopifyService (pas ShopifySyncService)
- [x] Diagramme de contexte (Figure 10) - 7 services notés + bugs notés
- [x] Diagramme de déploiement (Figure 11) - 22 composants, 7 services
- [x] Diagramme d'état - Cycle commande (Figure 12) - 13 statuts
- [x] Diagramme d'état - Cycle livraison (Figure 13) - 5 statuts
- [x] Diagramme de flux de données - DFD Niveau 1 (Figure 14)
- [x] Diagramme de composants (Figure 15) - architecture corrigée
- [x] Diagramme d'architecture système (Figure 16)

**Total : 17 diagrammes complets et fidèles à l'implémentation !**

### Bugs identifiés et notés dans les diagrammes

| # | Bug | Localisation | Diagrammes concernés |
|---|-----|--------------|---------------------|
| 1 | `Delivery::STATUS_IN_TRANSIT` constante inexistante | `AccueilDelivery::handoverToDriver()` ligne 78 | Figure 6b, Figure 7 |
| 2 | Incohérence schéma `notifications` table (morphs `notifiable`) vs modèle `Notification` (`user_id` direct) | `NotificationBell.php` vs `App\Models\Notification` | Figure 8, Figure 10 |
| 3 | `ShopifySyncService` inutilisé - `ShopifyService` est le vrai service | `ShopifySyncService.php` (déprécié) | Figure 7, Figure 9 |
| 4 | `ClientList` form référence `shopify_shop_url` (colonne drop par migration 2026_07_08) | `ClientList.php` ligne 33 | Figure 1 (model corrigé) |
| 5 | Migration `2026_07_16` migre `stock_manager` → `closing_agent` mais constante `stock_manager` reste dans code | `User.php` + routes | Figure 1, Figure 2 |
| 6 | **Rôle `delivery_agent` supprimé de l'interface utilisateur** - le livreur est créé en BDD (par admin) et assigné aux commandes, mais n'a plus aucun accès à l'application. Routes `orders` et `deliveries` retirées du middleware `delivery_agent` ; Dashboard, DeliveryList, OrderList, navigation et policies mises à jour | `routes/web.php`, `Dashboard.php`, `DeliveryList.php`, `OrderList.php`, `navigation.blade.php`, `OrderPolicy.php`, `DeliveryPolicy.php` | Figures 2, 5, 7, 8, 10, 12 |

---

FIN DU DOCUMENT


---

## 17. DIAGRAMME DE SÉQUENCE - INSCRIPTION NOUVEL UTILISATEUR (Nouveau)

> **Implémentation actuelle :** Laravel Breeze (routes/auth.php) avec validation email optionnelle

```mermaid
sequenceDiagram
    autonumber
    actor NewUser as Nouvel Utilisateur
    participant Browser as Navigateur
    participant RegisterCtrl as RegisterController
    participant Validator as Validation Laravel
    participant DB as Base de Données (MySQL dev)
    participant Mailer as Service Email
    
    NewUser->>Browser: Accès à /register
    Browser->>RegisterCtrl: GET /register
    RegisterCtrl-->>Browser: Afficher formulaire inscription
    Browser-->>NewUser: Formulaire (name, email, password, confirm)
    
    NewUser->>Browser: Remplir formulaire + soumettre
    Browser->>RegisterCtrl: POST /register (data)
    RegisterCtrl->>Validator: Valider données
    
    alt Données invalides
        Validator-->>RegisterCtrl: Erreurs validation
        RegisterCtrl-->>Browser: Afficher erreurs
        Browser-->>NewUser: Messages d'erreur
    else Données valides
        Validator-->>RegisterCtrl: OK
        RegisterCtrl->>DB: SELECT * FROM users WHERE email=?
        
        alt Email déjà existant
            DB-->>RegisterCtrl: User trouvé
            RegisterCtrl-->>Browser: Erreur: Email déjà utilisé
            Browser-->>NewUser: Message erreur
        else Email disponible
            DB-->>RegisterCtrl: Aucun user
            RegisterCtrl->>RegisterCtrl: Hasher le mot de passe
            RegisterCtrl->>DB: INSERT INTO users (name, email, password, role='client'<br/>client_id=NULL, status='active', email_verified_at=NULL)
            DB-->>RegisterCtrl: user_id créé
            
            Note over RegisterCtrl: Par défaut, role='client' et client_id=NULL<br/>→ Utilisateur sera redirigé vers ClientPendingAssociation
            
            RegisterCtrl->>Mailer: Envoyer email de vérification (optionnel)
            Mailer-->>RegisterCtrl: Email envoyé
            
            RegisterCtrl->>RegisterCtrl: Créer session utilisateur
            RegisterCtrl-->>Browser: Redirection vers /client/pending-association
            Browser->>RegisterCtrl: GET /client/pending-association
            
            RegisterCtrl->>ClientPendingComponent: Charger composant
            ClientPendingComponent-->>Browser: Afficher message d'attente
            Browser-->>NewUser: "Votre compte est en attente d'association<br/>par un administrateur"
        end
    end
    
    Note over NewUser,DB: L'administrateur doit ensuite :<br/>1. Créer un Client (ou en sélectionner un existant)<br/>2. Modifier le User pour assigner client_id<br/>3. L'utilisateur peut alors accéder au dashboard
```

---

## 18. DIAGRAMME DE SÉQUENCE - DÉCONNEXION (Logout) (Nouveau)

> **Implémentation :** Livewire Action `app/Livewire/Actions/Logout.php`

```mermaid
sequenceDiagram
    autonumber
    actor User as Utilisateur Connecté
    participant Navbar as Barre de Navigation
    participant LogoutAction as Logout (Livewire Action)
    participant Auth as Laravel Auth
    participant Session as Gestionnaire Session
    participant DB as Base de Données
    participant Browser as Navigateur
    
    User->>Navbar: Cliquer sur "Se déconnecter"
    Navbar->>LogoutAction: Déclencher logout()
    LogoutAction->>Auth: Auth::guard('web')->logout()
    Auth->>Session: Invalider session utilisateur
    Session->>DB: DELETE FROM sessions WHERE id=?
    DB-->>Session: Session supprimée
    Session-->>Auth: Session invalidée
    
    Auth->>Session: Régénérer token CSRF
    Session-->>Auth: Nouveau token
    
    LogoutAction->>Browser: request()->session()->invalidate()
    LogoutAction->>Browser: request()->session()->regenerateToken()
    
    LogoutAction-->>Browser: Redirection vers '/'
    Browser->>Browser: GET / (page d'accueil publique)
    Browser-->>User: Page d'accueil (non authentifié)
```

---

## 19. DIAGRAMME DE COMPOSANT - NOTIFICATIONBELL (Nouveau)

> **Implémentation :** `app/Livewire/NotificationBell.php` - Affichage temps réel des notifications dans la navbar

```mermaid
graph TB
    subgraph NotifSystem["Système de Notifications Temps Réel"]
        Bell["NotificationBell<br/>(Livewire Component)"]
        
        subgraph Display["Affichage"]
            Icon["🔔 Icône<br/>(badge avec count)"]
            Dropdown["Dropdown<br/>(liste notifications)"]
            UnreadCount["Nombre non lues<br/>(notifications.read_at IS NULL)"]
        end
        
        subgraph Actions["Actions Utilisateur"]
            MarkRead["Marquer comme lue<br/>markAsRead(notificationId)"]
            MarkAllRead["Tout marquer comme lu<br/>markAllAsRead()"]
            Delete["Supprimer<br/>deleteNotification(notificationId)"]
        end
        
        subgraph Sources["Sources de Notifications"]
            StockAlert["Alerte stock bas<br/>(Stock::isLow())"]
            OrderAssigned["Commande assignée<br/>(Order assigned_closer_id)"]
            DeliveryReady["Livraison prête<br/>(AccueilDelivery)"]
            ChatMessage["Nouveau message chat<br/>(CommunityMessage)"]
            SystemNotif["Notifications système<br/>(Admin)"]
        end
        
        subgraph DB["Base de Données"]
            NotifTable[("notifications<br/>user_id, type, title,<br/>message, data (JSON),<br/>read_at, created_at")]
        end
        
        Bell --> Icon
        Bell --> Dropdown
        Bell --> UnreadCount
        Icon -.->|"Click"| Dropdown
        
        Dropdown --> MarkRead
        Dropdown --> MarkAllRead
        Dropdown --> Delete
        
        StockAlert -->|"INSERT"| NotifTable
        OrderAssigned -->|"INSERT"| NotifTable
        DeliveryReady -->|"INSERT"| NotifTable
        ChatMessage -->|"INSERT"| NotifTable
        SystemNotif -->|"INSERT"| NotifTable
        
        Bell <-->|"SELECT * WHERE user_id=? AND read_at IS NULL"| NotifTable
        MarkRead -->|"UPDATE read_at=NOW()"| NotifTable
        MarkAllRead -->|"UPDATE read_at=NOW()"| NotifTable
        Delete -->|"DELETE FROM notifications"| NotifTable
        
        Bell -.->|"Polling toutes les 30s<br/>(wire:poll.30s)"| NotifTable
    end
    
    style NotifSystem fill:#e1f5ff
    style Bell fill:#bbdefb
    style NotifTable fill:#ffccbc
```

---

## 20. DIAGRAMME D'ÉTAT - CYCLE DE VIE D'UN UTILISATEUR (Nouveau)

```mermaid
stateDiagram-v2
    [*] --> NonInscrit: Visiteur
    
    NonInscrit --> Enregistré: Inscription (register)
    
    Enregistré --> AttenteAssociation: role=client + client_id=NULL
    Enregistré --> Actif: role!=client OU client_id assigné
    
    AttenteAssociation --> Actif: Admin assigne client_id
    AttenteAssociation --> Supprimé: Admin supprime compte
    
    Actif --> Suspendu: Admin change status='inactive'
    Suspendu --> Actif: Admin réactive status='active'
    
    Actif --> Supprimé: Admin supprime définitivement
    Suspendu --> Supprimé: Admin supprime définitivement
    
    Actif --> [*]: Compte actif
    Suspendu --> [*]: Compte suspendu (connexion bloquée)
    Supprimé --> [*]: Compte supprimé
    
    note right of AttenteAssociation
        Middleware CheckClientAssociation
        redirige vers /client/pending-association
        si role='client' ET client_id=NULL
    end note
    
    note right of Suspendu
        Middleware CheckRole vérifie le rôle
        mais PAS le statut (limitation actuelle)
        → Le compte suspendu peut encore
        tenter de se connecter (à améliorer)
    end note
    
    note right of Actif
        Accès complet selon le rôle :
        - admin : toutes les routes
        - accueil : orders, deliveries, accueil-deliveries, closers-performance
        - stock_manager : products, stocks, stock-preparation, import
        - closing_agent : orders, products, stocks, closing-deliveries, import
        - client : dashboard, products, stocks, stores, import, reports, community-chat
        - delivery_agent : AUCUNE ROUTE (entité BDD uniquement)
    end note
```

---

## 21. TABLEAU RÉCAPITULATIF - COMPOSANTS LIVEWIRE PAR ROUTE (Nouveau)

| # | Composant Livewire | Route | Middleware | Rôles autorisés | Fonction |
|---|-------------------|-------|------------|-----------------|----------|
| 1 | `Dashboard` | /dashboard | auth, verified, check.client.association | Tous (redirect Accueil→/accueil-deliveries) | Tableau de bord personnalisé |
| 2 | `NotificationBell` | N/A (navbar) | auth | Tous | Notifications temps réel |
| 3 | `CommunityChat` | /community-chat | role:admin,client,closing_agent,stock_manager | 4 rôles | Messagerie interne |
| 4 | `ProductList` | /products | role:admin,stock_manager,closing_agent,client | 4 rôles | Gestion catalogue produits |
| 5 | `OrderList` | /orders | role:admin,closing_agent,client,stock_manager,delivery_agent,accueil | 6 rôles | Liste des commandes |
| 6 | `StockList` | /stocks | role:admin,stock_manager,closing_agent,client | 4 rôles | Consultation stocks |
| 7 | `ClientList` | /clients | role:admin | Admin seul | Gestion clients marchands |
| 8 | `UserList` | /users | role:admin | Admin seul | Gestion utilisateurs |
| 9 | `StoreManager` | /stores | role:admin,client | 2 rôles | Gestion boutiques Shopify/Google Sheets |
| 10 | `DeliveryList` | /deliveries | role:admin,delivery_agent,closing_agent,accueil | 4 rôles | Suivi livraisons |
| 11 | `ClosingAgentDelivery` | /closing-deliveries | role:admin,closing_agent | 2 rôles | Livraisons du closeur |
| 12 | `AccueilDelivery` | /accueil-deliveries | role:admin,accueil | 2 rôles | Affectation livreurs |
| 13 | `CloserPerformance` | /closers-performance | role:admin,accueil | 2 rôles | Performances closeurs |
| 14 | `StockOrderPreparation` | /stock-preparation | role:admin,stock_manager | 2 rôles | Préparation physique commandes |
| 15 | `ShopifyImport` | /import | role:admin,closing_agent,client | 3 rôles | Import Shopify/Google Sheets/CSV |
| 16 | `ReportIndex` | /reports | role:admin,closing_agent,client | 3 rôles | Génération rapports PDF/Excel/CSV |
| 17 | `AuditIndex` | /audit | role:admin | Admin seul | Journal d'audit complet |
| 18 | `CommissionSettings` | /settings/commissions | role:admin | Admin seul | Paramétrage commissions |
| 19 | `ClientPendingAssociation` | /client/pending-association | auth | Client sans client_id | Attente association |
| 20 | `LoginForm` | /login | guest | Non connectés | Connexion |
| 21 | `Logout` | N/A (action) | auth | Tous | Déconnexion |

**Total : 21 composants Livewire** (19 pages + 2 composants intégrés navbar)

---

## ✅ LISTE DE VÉRIFICATION FINALE

- [x] Diagramme de classes (Figure 1) - ✅ Corrigé
- [x] Diagramme de cas d'utilisation - Système (Figure 2) - ✅ Corrigé (Delivery Agent retiré)
- [x] Diagramme de cas d'utilisation - Administrateur (Figure 3) - ✅ OK
- [x] Diagramme de cas d'utilisation - Agent de Closing (Figure 4) - ✅ OK
- [x] Diagramme de cas d'utilisation - Agent de Livraison (Figure 5) - ✅ **CORRIGÉ (entité BDD uniquement)**
- [x] Diagramme de cas d'utilisation - Agent Accueil (Figure 6b) - ✅ Ajouté
- [x] Diagramme de cas d'utilisation - Client (Figure 6) - ✅ OK
- [x] Diagramme d'activité - Import et traitement (Figure 7) - ✅ OK
- [x] Diagramme de séquence - Authentification (Figure 8) - ✅ Corrigé (MySQL/PostgreSQL)
- [x] Diagramme de séquence - Import et affectation (Figure 9) - ✅ Corrigé (MySQL/PostgreSQL)
- [x] Diagramme de contexte (Figure 10) - ✅ Corrigé (Delivery Agent précisé)
- [x] Diagramme de déploiement (Figure 11) - ✅ **CORRIGÉ (MySQL dev / PostgreSQL prod)**
- [x] Diagramme d'état - Cycle commande (Figure 12) - ✅ OK
- [x] Diagramme d'état - Cycle livraison (Figure 13) - ✅ OK
- [x] Diagramme de flux de données (Figure 14) - ✅ OK
- [x] Diagramme de composants (Figure 15) - ✅ Corrigé (MySQL/PostgreSQL)
- [x] Diagramme d'architecture système (Figure 16) - ✅ Corrigé (MySQL/PostgreSQL)
- [x] **Diagramme de séquence - Inscription (Figure 17) - ✅ AJOUTÉ**
- [x] **Diagramme de séquence - Logout (Figure 18) - ✅ AJOUTÉ**
- [x] **Diagramme de composant - NotificationBell (Figure 19) - ✅ AJOUTÉ**
- [x] **Diagramme d'état - Cycle utilisateur (Figure 20) - ✅ AJOUTÉ**
- [x] **Tableau récapitulatif - Composants Livewire (Figure 21) - ✅ AJOUTÉ**

**Total : 21 diagrammes complets + 1 tableau récapitulatif**

---

## 🎯 CORRECTIONS APPLIQUÉES

✅ **Base de données :** MySQL 8.0 (dev) / PostgreSQL 16 (prod) - corrigé partout
✅ **Agent de livraison :** Clarifié comme entité BDD uniquement (pas d'interface)
✅ **Inscription utilisateur :** Diagramme de séquence complet ajouté
✅ **Logout :** Diagramme de séquence ajouté
✅ **NotificationBell :** Diagramme de composant ajouté
✅ **Cycle de vie utilisateur :** Diagramme d'état ajouté
✅ **Tableau récapitulatif :** 21 composants Livewire documentés

---

FIN DU DOCUMENT - VERSION CORRIGÉE ET COMPLÈTE
