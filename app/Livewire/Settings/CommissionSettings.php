<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Paramètres des Commissions')]
class CommissionSettings extends Component
{
    public int $commission_zelabs;
    public int $commission_closer;
    public int $commission_delivery;

    public function mount(): void
    {
        $this->commission_zelabs = Setting::get('commission_zelabs', 4000);
        $this->commission_closer = Setting::get('commission_closer', 1000);
        $this->commission_delivery = Setting::get('commission_delivery', 1500);
    }

    public function save(): void
    {
        $this->validate([
            'commission_zelabs' => 'required|integer|min:0|max:100000',
            'commission_closer' => 'required|integer|min:0|max:100000',
            'commission_delivery' => 'required|integer|min:0|max:100000',
        ], [
            'commission_zelabs.required' => 'La commission Zelabs est obligatoire',
            'commission_zelabs.integer' => 'La commission Zelabs doit être un nombre entier',
            'commission_zelabs.min' => 'La commission Zelabs doit être positive',
            'commission_zelabs.max' => 'La commission Zelabs ne peut pas dépasser 100 000 FCFA',
            'commission_closer.required' => 'La commission closeur est obligatoire',
            'commission_closer.integer' => 'La commission closeur doit être un nombre entier',
            'commission_closer.min' => 'La commission closeur doit être positive',
            'commission_closer.max' => 'La commission closeur ne peut pas dépasser 100 000 FCFA',
            'commission_delivery.required' => 'La commission livreur est obligatoire',
            'commission_delivery.integer' => 'La commission livreur doit être un nombre entier',
            'commission_delivery.min' => 'La commission livreur doit être positive',
            'commission_delivery.max' => 'La commission livreur ne peut pas dépasser 100 000 FCFA',
        ]);

        Setting::set('commission_zelabs', $this->commission_zelabs);
        Setting::set('commission_closer', $this->commission_closer);
        Setting::set('commission_delivery', $this->commission_delivery);

        session()->flash('success', 'Les commissions ont été mises à jour avec succès');
        
        $this->dispatch('commission-updated');
    }

    public function render()
    {
        return view('livewire.settings.commission-settings');
    }
}
