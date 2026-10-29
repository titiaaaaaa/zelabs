<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Compte en attente')]
class ClientPendingAssociation extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $neighborhood = '';
    public bool $requestSent = false;

    public function mount(): void
    {
        $user = auth()->user();
        
        // Rediriger si l'utilisateur n'est pas un client ou a déjà un client_id
        if (!$user->isClient() || $user->client_id) {
            redirect()->route('dashboard');
        }

        // Pré-remplir avec les infos du compte
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
    }

    public function sendRequest(): void
    {
        // Log de debug
        logger('sendRequest appelée');
        
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:50',
            'neighborhood' => 'required|string|max:255',
        ], [
            'name.required' => 'Le nom est obligatoire',
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être valide',
            'phone.required' => 'Le téléphone est obligatoire',
            'neighborhood.required' => 'Le quartier est obligatoire',
        ]);

        logger('Validation réussie');

        try {
            // Récupérer tous les admins
            $admins = User::where('role', User::ROLE_ADMIN)->get();
            
            logger('Admins trouvés: ' . $admins->count());

            if ($admins->isEmpty()) {
                session()->flash('error', 'Aucun administrateur disponible. Veuillez réessayer plus tard.');
                return;
            }

            // Envoyer un email à chaque admin
            foreach ($admins as $admin) {
                Mail::send('emails.client-association-request', [
                    'userName' => $this->name,
                    'userEmail' => $this->email,
                    'userPhone' => $this->phone,
                    'neighborhood' => $this->neighborhood,
                    'userId' => auth()->id(),
                ], function ($message) use ($admin) {
                    $message->to($admin->email)
                            ->subject('Nouvelle demande d\'association client - ZLMS');
                });
                logger('Email envoyé à: ' . $admin->email);
            }

            $this->requestSent = true;
            logger('requestSent = true');
            
            session()->flash('success', 'Votre demande a été envoyée avec succès aux administrateurs.');
            logger('Message flash créé');
        } catch (\Exception $e) {
            logger('Erreur: ' . $e->getMessage());
            session()->flash('error', 'Erreur lors de l\'envoi de la demande : ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.client-pending-association');
    }
}
