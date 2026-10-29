# Configuration Google Sheets pour ZLMS

## Problème actuel
Erreur : "The caller does not have permission"

Cette erreur signifie que la clé API ne peut pas accéder au Google Sheet car celui-ci n'est pas public.

## Solution 1 : Rendre le Google Sheet public (RECOMMANDÉ pour test)

### Étapes :
1. Ouvrez votre Google Sheet
2. Cliquez sur le bouton **"Partager"** en haut à droite
3. Cliquez sur **"Modifier les personnes ayant accès à ce contenu"**
4. Choisissez **"Toute personne disposant du lien"**
5. Assurez-vous que le rôle est **"Lecteur"** (read-only)
6. Cliquez sur **"Copier le lien"** puis **"Terminé"**

⚠️ **IMPORTANT** : Ne mettez jamais de données sensibles (mots de passe, données bancaires) dans une feuille publique !

---

## Solution 2 : Utiliser un Service Account (RECOMMANDÉ pour production)

Pour un accès sécurisé sans rendre le sheet public :

### 1. Créer un Service Account dans Google Cloud Console

1. Allez sur [Google Cloud Console](https://console.cloud.google.com/)
2. Créez un nouveau projet ou sélectionnez un projet existant
3. Activez l'API Google Sheets :
   - Menu ≡ → APIs & Services → Library
   - Recherchez "Google Sheets API"
   - Cliquez sur "Enable"

4. Créez un Service Account :
   - Menu ≡ → IAM & Admin → Service Accounts
   - Cliquez sur "CREATE SERVICE ACCOUNT"
   - Nom : `zlms-sheets-reader`
   - Description : `Service account pour lire les Google Sheets dans ZLMS`
   - Cliquez sur "CREATE AND CONTINUE"
   - Rôle : Aucun rôle nécessaire pour ce cas
   - Cliquez sur "DONE"

5. Créez une clé JSON :
   - Cliquez sur le service account que vous venez de créer
   - Onglet "KEYS"
   - ADD KEY → Create new key
   - Type : JSON
   - Cliquez sur "CREATE"
   - Le fichier JSON sera téléchargé automatiquement

6. Placez le fichier JSON téléchargé dans :
   ```
   c:\laragon\www\Zelabs\storage\app\google-sheets-credentials.json
   ```

### 2. Partager le Google Sheet avec le Service Account

1. Ouvrez le fichier JSON téléchargé
2. Copiez la valeur de `client_email` (ex: zlms-sheets-reader@project-id.iam.gserviceaccount.com)
3. Ouvrez votre Google Sheet
4. Cliquez sur "Partager"
5. Collez l'email du service account
6. Assurez-vous que le rôle est **"Lecteur"**
7. Décochez "Notifier les personnes" (ce n'est pas un vrai email)
8. Cliquez sur "Partager"

### 3. Mettre à jour le code

Le fichier `GoogleSheetsService.php` doit être modifié pour utiliser OAuth2 au lieu d'une simple clé API.

---

## Solution 3 : Vérifier les restrictions de la clé API

Si vous voulez continuer avec la clé API simple :

1. Allez sur [Google Cloud Console](https://console.cloud.google.com/)
2. Menu ≡ → APIs & Services → Credentials
3. Trouvez votre clé API : `AIzaSyCsmx7E-YqoYHJ_YBvk8tmgPWacla7-rAU`
4. Cliquez dessus pour voir ses restrictions
5. Vérifiez :
   - ✅ Google Sheets API doit être dans la liste des APIs autorisées
   - ✅ Pas de restrictions IP qui bloqueraient votre serveur
   - ✅ La clé n'est pas expirée ou révoquée

---

## Quelle solution choisir ?

| Solution | Avantages | Inconvénients | Usage |
|----------|-----------|---------------|-------|
| **Sheet public** | ✅ Simple et rapide<br>✅ Aucune config complexe | ⚠️ Données accessibles publiquement | Tests/Démo uniquement |
| **Service Account** | ✅ Sécurisé<br>✅ Contrôle des accès<br>✅ Production-ready | ⚠️ Configuration plus longue | **RECOMMANDÉ pour production** |
| **Clé API** | ✅ Simple | ⚠️ Ne fonctionne que pour sheets publics | Tests uniquement |

---

## Test rapide

Pour tester rapidement, commencez par la **Solution 1** (rendre le sheet public).
Si ça fonctionne, vous saurez que le problème est bien lié aux permissions.
Ensuite, implémentez la **Solution 2** pour sécuriser l'accès.
