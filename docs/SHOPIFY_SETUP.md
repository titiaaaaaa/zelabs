# Configuration Shopify - Connexion par Token

## Vue d'ensemble

L'application Zelabs se connecte directement à votre boutique Shopify en utilisant un jeton d'accès de l'API Admin. Cette méthode est plus simple et plus directe que OAuth.

## Étapes pour obtenir votre token Shopify

### 1. Accédez aux paramètres de votre boutique Shopify

1. Connectez-vous à votre compte Shopify
2. Cliquez sur **Paramètres** (en bas à gauche)
3. Sélectionnez **Applications et canaux de vente**

### 2. Créez une application personnalisée

1. Cliquez sur **Développer des applications**
2. Si c'est votre première fois, cliquez sur **Autoriser le développement d'applications personnalisées**
3. Cliquez sur **Créer une application**
4. Donnez un nom à votre application (ex: "Zelabs Integration")
5. Cliquez sur **Créer une application**

### 3. Configurez les permissions (Scopes)

1. Dans l'onglet **Configuration**, trouvez la section **Accès à l'API Admin**
2. Cliquez sur **Configurer**
3. Sélectionnez les permissions suivantes :

#### Produits
- ✅ `read_products` - Lire les produits
- ✅ `write_products` - Modifier les produits

#### Commandes
- ✅ `read_orders` - Lire les commandes
- ✅ `write_orders` - Modifier les commandes

#### Inventaire
- ✅ `read_inventory` - Lire l'inventaire
- ✅ `write_inventory` - Modifier l'inventaire

4. Cliquez sur **Enregistrer**

### 4. Installez l'application

1. Cliquez sur l'onglet **Installation de l'application**
2. Cliquez sur **Installer l'application**
3. Confirmez l'installation

### 5. Récupérez votre token d'accès

1. Une fois l'application installée, vous verrez apparaître le **Jeton d'accès de l'API Admin**
2. ⚠️ **IMPORTANT** : Ce token commence par `shpat_` et non `shpca_`
3. Cliquez sur **Révéler le jeton une seule fois** et copiez-le
4. ⚠️ **ATTENTION** : Vous ne pourrez voir ce token qu'une seule fois. Conservez-le en lieu sûr.

### 6. Configurez Zelabs

1. Allez dans Zelabs → **Gestion des Boutiques**
2. Cliquez sur **Nouvelle Boutique** ou modifiez une boutique existante
3. Remplissez les champs :
   - **Nom de la boutique** : Un nom descriptif
   - **Client** : Sélectionnez le client associé
   - **URL Shopify** : Votre domaine (ex: `mon-magasin.myshopify.com`)
   - **Jeton d'accès** : Collez le token obtenu à l'étape 5
4. Cliquez sur **Créer et connecter**

## Vérification de la connexion

Une fois la boutique créée :
1. Cliquez sur l'icône ⚡ (éclair) à côté de la boutique
2. Si la connexion est réussie, vous verrez un message de confirmation
3. Vous pouvez maintenant importer vos produits et commandes depuis la page **Import & Shopify**

## Sécurité

- ✅ Le token est automatiquement chiffré dans la base de données
- ✅ Seuls les administrateurs et le client propriétaire peuvent voir et modifier les tokens
- ⚠️ Ne partagez jamais votre token Shopify
- ⚠️ Si vous pensez que votre token a été compromis, désinstallez l'application dans Shopify et créez-en une nouvelle

## Dépannage

### Erreur 401 : Jeton d'accès invalide
- Vérifiez que vous avez copié le bon token (celui qui commence par `shpat_`)
- Assurez-vous de ne pas avoir inclus d'espaces avant ou après le token
- Le token peut avoir expiré, créez une nouvelle application

### Erreur 403 : Permissions insuffisantes
- Retournez dans les paramètres de l'application Shopify
- Vérifiez que toutes les permissions nécessaires sont activées
- Réinstallez l'application après avoir modifié les permissions

### Erreur de connexion
- Vérifiez que l'URL Shopify est correcte (ex: `mon-magasin.myshopify.com`)
- Vérifiez votre connexion Internet
- Assurez-vous que votre boutique Shopify est active

## Support

Pour toute question ou problème, contactez l'équipe Zelabs.
