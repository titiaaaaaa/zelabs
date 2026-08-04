# Rapport de Revue de l'Interface et d'Architecture Avancée — Zelabs

Ce rapport présente une analyse approfondie du style visuel (UI) actuel du projet, des fonctionnalités implémentées, ainsi que des diagrammes UML et un plan d'architecture avancé pour l'application.

---

## 1. Revue du Style d'Interface Actuel (UI/UX)

L'application **Zelabs** propose un design moderne et hautement soigné, typé "SaaS de logistique Premium".

### Palette de Couleurs & Thème
- **Thème principal :** Midnight Blue (Gamme de bleu ardoise foncé et profond allant du `#f0f3fa` au `#0b1120`).
- **Mode Sombre (Dark Mode) :** Géré via la classe `.dark` sur la balise `<html>`/`<body>`. Le fond passe à un bleu très profond (`#0b1120`, `bg-midnight-950`) avec des textes contrastés clairs (`text-slate-200`).
- **Mode Clair (Light Mode) :** Géré via des tons doux et épurés (`bg-slate-50`, `text-slate-900`).

### Typographie
- **Police globale :** **Outfit** de Google Fonts. Une typographie géométrique, moderne et très lisible, idéale pour les tableaux de bord denses en données.

### Effets Spécifiques & Graphismes
- **Glassmorphism :** Des classes utilitaires dédiées permettent un rendu translucide moderne :
  - `.glass` : Fond blanc translucide (`bg-white/70 backdrop-blur-md`) avec bordure fine et ombre portée.
  - `.glass-dark` & `.glass-card` : Fonds sombres translucides (`bg-midnight-900/70` ou `rgba(15, 23, 42, 0.6)`) avec flou d'arrière-plan de 12px pour une ambiance technologique futuriste.
- **Micro-interactions & Animations :**
  - `.animate-fade-in` : Animation fluide d'apparition progressive (opacité 0 à 1).
  - `.animate-in` : Animation d'apparition avec légère mise à l'échelle (scale) et translation verticale pour donner un effet organique.
- **Scrollbars personnalisés :** Fines barres de défilement (6px) arrondies, qui s'intègrent discrètement et s'adaptent dynamiquement au mode sombre.

---

## 2. Analyse des Fonctionnalités Implémentées

L'application Zelabs gère la logistique e-commerce de bout en bout pour des clients marchands grâce à un système de rôles rigoureux :

1. **Rôles & Permissions (Middleware `CheckRole`) :**
   - `admin` : Accès global complet (utilisateurs, clients, audit, etc.).
   - `stock_manager` : Gestion des produits, des stocks, des livraisons et imports Shopify.
   - `closing_agent` : Prise en charge et confirmation téléphonique/validation des commandes.
   - `delivery_agent` : Suivi et mise à jour des livraisons physiques.
   - `client` : Accès limité à ses propres rapports, commandes et produits.

2. **Cycle de Vie des Commandes (`Order` & `OrderItem`) :**
   - Les commandes transitent par des statuts précis : `Nouvelle`, `En attente`, `En cours de closing`, `Confirmée`, `Refusée`, `Préparée`, `Expédiée`, `En livraison`, `Livrée`, `Retournée`, etc.
   - **Déduction automatique des stocks :** À la création d'un `OrderItem`, un trigger Eloquent (`booted()`) déduit automatiquement la quantité disponible en stock et crée un historique dans `StockMovement`.
   - **Restitution automatique des stocks :** En cas d'annulation ou de suppression d'une ligne de commande, le stock est ré-incrémenté proprement.

3. **Synchronisation Externe (Shopify Import) :**
   - Composant Livewire `ShopifyImport` permettant de rapatrier directement les commandes de boutiques externes vers l'espace Zelabs.

4. **Journal d'Audit (`AuditLog`) :**
   - Intégration d'un trait `HasAuditTrail` sur les modèles clés pour enregistrer automatiquement l'historique des actions utilisateurs (qui a modifié quoi et quand).

---

## 3. Diagramme de Classes UML (Mermaid)

Le diagramme ci-dessous illustre l'architecture des modèles de données et leurs relations au sein de Zelabs :

```mermaid
classDiagram
    direction TB
    
    class User {
        +int id
        +string name
        +string email
        +string role [admin|stock_manager|closing_agent|delivery_agent|client]
        +int? client_id
        +isClient() bool
    }

    class Client {
        +int id
        +string name
        +string domain_shopify
        +string api_token_shopify
    }

    class Product {
        +int id
        +int client_id
        +string sku
        +string name
        +string category
        +decimal price
        +getIsLowStockAttribute() bool
        +getAvailableQuantityAttribute() int
    }

    class Stock {
        +int id
        +int product_id
        +int quantity
        +int alert_threshold
        +string location
        +addQuantity(int amount)
        +removeQuantity(int amount)
        +isLow() bool
    }

    class StockMovement {
        +int id
        +int product_id
        +int user_id
        +string type [IN|OUT]
        +int quantity
        +string reference_type
        +int reference_id
        +string notes
    }

    class Order {
        +int id
        +int client_id
        +string status
        +decimal total
        +string customer_name
        +string customer_address
        +int? assigned_closer_id
        +int? assigned_delivery_id
        +getIsClosedAttribute() bool
    }

    class OrderItem {
        +int id
        +int order_id
        +int product_id
        +int quantity
        +decimal price
        +getLineTotalAttribute() float
    }

    class Delivery {
        +int id
        +int order_id
        +string status
        +string tracking_number
        +string carrier
    }

    class AuditLog {
        +int id
        +int user_id
        +string auditable_type
        +int auditable_id
        +string action
        +json old_values
        +json new_values
    }

    User "1" --> "0..1" Client : appartient_a
    Client "1" --> "*" Product : possede
    Client "1" --> "*" Order : passe
    Product "1" --> "1" Stock : a_pour_stock
    Product "1" --> "*" StockMovement : subit
    Order "1" --> "*" OrderItem : contient
    OrderItem "1" --> "1" Product : reference
    Order "1" --> "0..1" Delivery : génère
    User "1" --> "*" StockMovement : effectue
    User "1" --> "*" Order : attribue_closer (assigned_closer_id)
    User "1" --> "*" Order : attribue_delivery (assigned_delivery_id)
    User "1" --> "*" AuditLog : déclenche
```

---

## 4. Diagramme de Séquence UML — Processus de Commande (Mermaid)

Le diagramme suivant présente le flux séquentiel complet allant de l'import de commande (via Shopify) jusqu'à sa livraison finale :

```mermaid
sequenceDiagram
    autonumber
    actor Client as Marchand / Admin
    participant Shopify as Shopify API
    participant Zelabs as Livewire / Laravel
    participant DB as Base de Données
    participant Agent as Agent de Livraison

    Client->>Zelabs: Déclencher l'importation (ShopifyImport)
    Zelabs->>Shopify: Requête GET /admin/api/orders.json
    Shopify-->>Zelabs: Retourne les commandes JSON
    Zelabs->>DB: Créer Order & OrderItem
    activate DB
    Note over DB: Trigger booted() de OrderItem
    DB->>DB: Déduire les quantités de Stock
    DB->>DB: Enregistrer StockMovement (TYPE_OUT)
    DB-->>Zelabs: Confirmation d'enregistrement
    deactivate DB
    Zelabs-->>Client: Affichage des nouvelles commandes importées

    Note over Zelabs: Le Closing Agent confirme l'appel client
    Client->>Zelabs: Passer le statut à 'Confirmée'
    Zelabs->>DB: Mettre à jour le statut de la commande

    Note over Zelabs: Le Stock Manager prépare la commande
    Zelabs->>DB: Assigner un agent de livraison & statut 'En livraison'
    
    Agent->>Zelabs: Marquer la commande comme 'Livrée'
    Zelabs->>DB: Mettre à jour l'ordre & finaliser la livraison
    Zelabs->>DB: Journaliser l'activité (AuditLog)
```

---

## 5. Plan d'Architecture Avancé

Le système suit une architecture monolithique modulaire moderne basée sur **Laravel, Livewire et Eloquent** :

1. **Couche Présentation (Blade / Livewire / Tailwind CSS)**
   - Utilisation intensive de Livewire pour des interfaces dynamiques et réactives "Single Page App" sans surcharge de framework JS (comme Vue/React).
   - Les formulaires et listes profitent d'un design homogène basé sur la police Google **Outfit** et des effets de transparence **Glassmorphism** de haute qualité.

2. **Couche Application / Logique Métier**
   - **Services métier dédiés** (ex: `ReportService` pour agréger les performances, calculateurs de commissions, importateurs tiers).
   - **Sécurité et Rôles :** Middleware `CheckRole` interceptant chaque requête et restreignant l'accès en fonction des droits utilisateur.

3. **Couche de Données et Intégrations**
   - **Eloquent ORM** : Gestion des schémas, scopes locaux réutilisables (ex: `scopeLowStock()`), et hooks du cycle de vie (booted callbacks) pour l'intégrité transactionnelle des stocks.
   - **Shopify API Client** : Connecteur externe pour synchroniser automatiquement les ventes.

---

## 6. Scripts PlantUML Dédiés

Pour vous permettre de générer ou de modifier facilement ces diagrammes sur n'importe quel éditeur compatible PlantUML (ou via VS Code), les scripts complets ont été créés séparément :
- Le diagramme de classes est disponible dans [class_diagram.puml](./class_diagram.puml)
- Le diagramme de séquence est disponible dans [sequence_diagram.puml](./sequence_diagram.puml)
- Le diagramme des cas d'utilisation est disponible dans [use_case_diagram.puml](./use_case_diagram.puml)


