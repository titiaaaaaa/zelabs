# 🔧 Debug - Problème de déconnexion

## Modifications effectuées

### 1. Composant PHP (`ClientPendingAssociation.php`)

```php
public function logout(Logout $logout)
{
    $logout();
    
    // Redirection vers la page d'accueil
    $this->redirectRoute('login');
}
```

**Points vérifiés :**
- ✅ Import de `use App\Livewire\Actions\Logout;`
- ✅ La classe `Logout` existe et fonctionne (utilisée ailleurs)
- ✅ Utilisation de `$this->redirectRoute()` au lieu de `redirect()`
- ✅ La route 'login' existe dans `routes/auth.php`

### 2. Vue Blade (2 boutons modifiés)

```blade
<button wire:click="logout" wire:loading.attr="disabled">
    <span wire:loading.remove wire:target="logout">
        <i class="ti ti-logout"></i> Se déconnecter
    </span>
    <span wire:loading wire:target="logout">
        Déconnexion...
    </span>
</button>
```

**Ajouts :**
- ✅ Indicateur de chargement visuel
- ✅ Désactivation du bouton pendant l'action
- ✅ Message "Déconnexion..." pendant le traitement

---

## 🧪 Tests à effectuer

### Test 1 : Vérifier que Livewire fonctionne
1. Ouvrir la console du navigateur (F12)
2. Aller sur la page `client/pending-association`
3. Cliquer sur "Se déconnecter"
4. Observer dans la console s'il y a des erreurs JavaScript

**Erreurs possibles :**
- Livewire n'est pas chargé
- Conflit JavaScript
- CSRF token invalide

### Test 2 : Vérifier les logs Laravel
```bash
# Vider les logs
php artisan log:clear

# Ou manuellement supprimer
del storage\logs\laravel.log

# Effectuer la déconnexion
# Puis vérifier les logs
type storage\logs\laravel.log
```

### Test 3 : Test direct de la classe Logout
```bash
php artisan tinker
```

```php
$user = User::find(1); // Remplacer par l'ID du client
Auth::login($user);
Auth::check(); // Doit retourner true

$logout = new App\Livewire\Actions\Logout();
$logout();
Auth::check(); // Doit retourner false
```

---

## 🔍 Causes possibles

### 1. Livewire n'est pas correctement chargé
**Vérifier dans `layouts/guest.blade.php` :**
```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

**Vérifier dans `resources/js/app.js` :**
```js
import './bootstrap';
```

### 2. CSRF Token manquant
**Vérifier dans `layouts/guest.blade.php` :**
```blade
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### 3. Middleware bloque la déconnexion
**Vérifier le middleware `CheckClientAssociation` :**
```php
if (!$request->routeIs('client.pending-association') && !$request->routeIs('logout')) {
    return redirect()->route('client.pending-association');
}
```

---

## 🛠️ Solutions alternatives

### Solution 1 : Utiliser un formulaire POST classique

```blade
<form method="POST" action="{{ route('logout') }}" class="inline">
    @csrf
    <button type="submit" class="...">
        <i class="ti ti-logout"></i> Se déconnecter
    </button>
</form>
```

**Avantage :** Fonctionne sans Livewire  
**Inconvénient :** Pas d'indicateur de chargement fluide

### Solution 2 : JavaScript natif + fetch

```blade
<button onclick="handleLogout(event)" class="...">
    <i class="ti ti-logout"></i> Se déconnecter
</button>

<script>
async function handleLogout(event) {
    event.preventDefault();
    
    try {
        const response = await fetch('/logout', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        
        if (response.ok) {
            window.location.href = '/login';
        }
    } catch (error) {
        console.error('Logout error:', error);
        alert('Erreur lors de la déconnexion');
    }
}
</script>
```

### Solution 3 : Alpine.js (si disponible)

```blade
<div x-data="{ loading: false }">
    <button 
        @click="loading = true; $wire.logout()" 
        :disabled="loading"
        class="...">
        <span x-show="!loading">Se déconnecter</span>
        <span x-show="loading">Déconnexion...</span>
    </button>
</div>
```

---

## 📊 Checklist de diagnostic

- [ ] Console navigateur : Pas d'erreur JavaScript
- [ ] Network tab : Requête Livewire est envoyée
- [ ] Logs Laravel : Pas d'exception PHP
- [ ] Session : Token CSRF valide
- [ ] Middleware : Autorise la route logout
- [ ] Auth::check() retourne false après logout
- [ ] Redirection vers /login fonctionne

---

## 🔄 Si rien ne fonctionne

**Utiliser la solution 1 (formulaire POST classique) :**

C'est la méthode la plus fiable et simple. Livewire peut avoir des conflits, mais un formulaire POST Laravel natif fonctionne toujours.

```blade
<!-- Bouton 1 dans le formulaire -->
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="flex-1 py-3 rounded-xl ...">
        <i class="ti ti-logout"></i> Se déconnecter
    </button>
</form>

<!-- Bouton 2 dans la section confirmée -->
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="py-3 px-8 rounded-xl ...">
        <i class="ti ti-logout"></i> Se déconnecter
    </button>
</form>
```

Cette approche bypass complètement Livewire et utilise le système d'authentification natif de Laravel.
