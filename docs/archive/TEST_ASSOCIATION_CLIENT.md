# 🧪 TEST - Association Client

## ✅ Ce qui a été corrigé

### 1. **Structure HTML** ✓
- Formulaires séparés (pas d'imbrication)
- Balise `<div>` wrapper ajoutée pour Livewire

### 2. **Messages flash** ✓
- Messages en position fixe (top-right)
- Messages également en bas de page
- Style avec backdrop-blur et animation

### 3. **Debug ajouté** ✓
- Logs à chaque étape de `sendRequest()`
- Permet de voir exactement où ça bloque

### 4. **Email testé** ✓
- Test manuel réussi (voir `test-email.php`)
- 1 admin trouvé : atidigatitia@gmail.com
- Email enregistré dans `storage/logs/laravel.log`

---

## 🧪 Instructions de test

### Étape 1 : Préparer un compte client test

```bash
php artisan tinker
```

```php
// Créer un utilisateur client sans client_id
$user = new App\Models\User();
$user->name = 'Client Test';
$user->email = 'client.test@example.com';
$user->password = bcrypt('password');
$user->role = 'client';
$user->client_id = null;  // ← Important !
$user->save();

echo "Utilisateur créé : ID = " . $user->id;
exit;
```

### Étape 2 : Se connecter avec ce compte

1. Aller sur `/login`
2. Email : `client.test@example.com`
3. Mot de passe : `password`
4. Vous devez être redirigé automatiquement vers `/client/pending-association`

### Étape 3 : Tester l'envoi

1. Remplir le formulaire (les champs nom, email, téléphone sont pré-remplis)
2. Remplir le champ "Quartier" (ex: "Cocody Test")
3. Cliquer sur "Envoyer la demande"

### Étape 4 : Vérifier les logs

```bash
# Voir tous les logs
type storage\logs\laravel.log

# Ou voir uniquement les logs de debug
type storage\logs\laravel.log | Select-String "sendRequest"
```

**Vous devriez voir :**
```
[2026-08-05 XX:XX:XX] local.DEBUG: sendRequest appelée
[2026-08-05 XX:XX:XX] local.DEBUG: Validation réussie
[2026-08-05 XX:XX:XX] local.DEBUG: Admins trouvés: 1
[2026-08-05 XX:XX:XX] local.DEBUG: Email envoyé à: atidigatitia@gmail.com
[2026-08-05 XX:XX:XX] local.DEBUG: requestSent = true
[2026-08-05 XX:XX:XX] local.DEBUG: Message flash créé
```

### Étape 5 : Vérifier l'affichage

**Si ça fonctionne :**
- ✅ Un message vert apparaît en haut à droite : "Votre demande a été envoyée avec succès"
- ✅ La page affiche la section de confirmation avec l'icône verte
- ✅ Le récapitulatif des informations est affiché

**Si ça ne fonctionne pas :**
- ❌ Aucun message n'apparaît
- ❌ La page ne change pas
- → Vérifier les logs pour voir où ça bloque

---

## 🔍 Diagnostic des problèmes

### Problème 1 : "sendRequest appelée" n'apparaît pas dans les logs

**Cause :** Livewire ne déclenche pas la méthode

**Solutions :**
1. Vérifier la console navigateur (F12) pour des erreurs JavaScript
2. Vérifier que Livewire est chargé :
   ```html
   <!-- Dans layouts/guest.blade.php -->
   @vite(['resources/css/app.css', 'resources/js/app.js'])
   ```
3. Vérifier le token CSRF :
   ```html
   <meta name="csrf-token" content="{{ csrf_token() }}">
   ```

### Problème 2 : Les logs apparaissent mais pas le message de succès

**Cause :** Les messages flash ne sont pas affichés correctement

**Solution :**
- Vérifier que la propriété `$requestSent` passe à `true`
- Vérifier l'affichage conditionnel `@if(!$requestSent)` vs `@else`

### Problème 3 : Erreur d'envoi d'email

**Cause :** Configuration email incorrecte

**Solution :**
En mode développement, `.env` doit avoir :
```env
MAIL_MAILER=log
```

Pour tester en vrai :
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io  # ou autre
MAIL_PORT=2525
MAIL_USERNAME=votre-username
MAIL_PASSWORD=votre-password
```

---

## 📊 Checklist complète

- [ ] Compte client créé avec `client_id = null`
- [ ] Connexion réussie
- [ ] Redirection automatique vers `/client/pending-association`
- [ ] Formulaire s'affiche correctement
- [ ] Champs pré-remplis (nom, email, téléphone)
- [ ] Remplissage du champ "Quartier"
- [ ] Clic sur "Envoyer la demande"
- [ ] Logs de debug apparaissent dans `laravel.log`
- [ ] "sendRequest appelée" ✓
- [ ] "Validation réussie" ✓
- [ ] "Admins trouvés: 1" ✓
- [ ] "Email envoyé à: ..." ✓
- [ ] "requestSent = true" ✓
- [ ] "Message flash créé" ✓
- [ ] Message de succès s'affiche en haut à droite
- [ ] Page passe à la section "Demande envoyée !"
- [ ] Email enregistré dans `storage/logs/laravel.log`

---

## 🎯 Résultat attendu

### Email dans les logs

```
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    ...
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏪 ZLMS</h1>
            <p>Nouvelle demande d'association client</p>
        </div>
        
        <div class="content">
            <p>Bonjour,</p>
            
            <p>Un nouvel utilisateur a créé un compte...</p>
            
            <div class="info-box">
                <h3>📋 Informations de l'utilisateur</h3>
                
                <div class="info-item">
                    <span class="label">👤 Nom complet :</span>
                    <span>Client Test</span>
                </div>
                ...
            </div>
        </div>
    </div>
</body>
</html>
```

---

## 🛠️ Commandes utiles

```bash
# Effacer les logs
Remove-Item storage\logs\laravel.log

# Voir les logs en temps réel
Get-Content storage\logs\laravel.log -Wait -Tail 10

# Vider tous les caches
php artisan optimize:clear

# Tester l'email manuellement
php test-email.php

# Voir les admins en base
php artisan tinker --execute="echo App\Models\User::where('role', 'admin')->count();"

# Supprimer un compte test
php artisan tinker --execute="App\Models\User::where('email', 'client.test@example.com')->delete();"
```

---

## 📝 Prochaines étapes si tout fonctionne

1. **Retirer les logs de debug** une fois que tout marche
2. **Configurer un vrai service SMTP** pour la production
3. **Ajouter une interface admin** pour gérer les demandes en attente
4. **Créer une notification** dans l'interface admin
5. **Envoyer un email de confirmation** au client quand son compte est associé

---

**Date du test :** 5 août 2026  
**Configuration :** Local (Laragon)  
**Mailer :** log (développement)  
