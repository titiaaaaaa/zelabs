<div class="space-y-6">

    {{-- Alerte pour client sans client_id --}}
    @if(auth()->user()->isClient() && !auth()->user()->client_id)
        <div class="glass-card rounded-2xl px-6 py-4 flex items-start gap-4 border-2 border-red-500/20 bg-red-500/5">
            <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-alert-triangle text-2xl text-red-400"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-base font-bold text-red-400 mb-2">Compte non associé</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mb-3">
                    Votre compte n'est pas encore associé à un compte client marchand. 
                    Vous devez compléter votre profil et contacter l'administrateur pour accéder aux fonctionnalités.
                </p>
                <a href="{{ route('client.pending-association') }}" wire:navigate
                    class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition-all">
                    <i class="ti ti-arrow-right"></i>
                    Compléter mon profil
                </a>
            </div>
        </div>
    @endif

    {{-- Header avec titre et KPIs --}}
    <div class="flex items-start justify-between gap-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Import de Commandes</h1>
            <p class="text-sm text-slate-400 mt-1">Synchronisez vos commandes depuis Google Sheets</p>
        </div>
        
        {{-- KPIs compacts --}}
        <div class="flex gap-3">
            @foreach([
                ["Aujourd'hui", $stats['total_today'], 'ti-calendar-today', 'bg-indigo-500/10', 'text-indigo-400'],
                ['Nouvelles', $stats['new'], 'ti-sparkles', 'bg-blue-500/10', 'text-blue-400'],
                ['En attente', $stats['pending'], 'ti-clock', 'bg-amber-500/10', 'text-amber-400'],
            ] as [$label, $count, $icon, $bg, $text])
                <div class="glass-card p-3 rounded-xl flex items-center gap-3 min-w-[120px]">
                    <div class="w-10 h-10 rounded-lg {{ $bg }} flex items-center justify-center shrink-0">
                        <i class="ti {{ $icon }} text-lg {{ $text }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-medium">{{ $label }}</p>
                        <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $count }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Message résultat --}}
    @if($message)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
            class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border
            {{ $msgStatus === 'success' ? 'border-emerald-500/20 bg-emerald-500/5' : ($msgStatus === 'warning' ? 'border-amber-500/20 bg-amber-500/5' : 'border-red-500/20 bg-red-500/5') }}">
            <i class="ti ti-{{ $msgStatus === 'success' ? 'circle-check text-emerald-400' : ($msgStatus === 'warning' ? 'alert-triangle text-amber-400' : 'alert-circle text-red-400') }} text-xl"></i>
            <span class="flex-1 text-sm {{ $msgStatus === 'success' ? 'text-emerald-400' : ($msgStatus === 'warning' ? 'text-amber-400' : 'text-red-400') }}">{{ $message }}</span>
            <button wire:click="dismissMessage" class="text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                <i class="ti ti-x text-sm"></i>
            </button>
        </div>
    @endif

    {{-- Résultats erreurs --}}
    @if($showResults && !empty($results['errors']))
        <div class="glass-card rounded-2xl p-5 border border-red-500/10 bg-red-500/5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="ti ti-alert-triangle text-amber-400"></i> 
                    Erreurs d'import ({{ count($results['errors']) }})
                </h3>
                <button wire:click="dismissMessage" class="text-slate-400 hover:text-slate-900 dark:hover:text-white text-xs">
                    Masquer
                </button>
            </div>
            <div class="space-y-1 max-h-60 overflow-y-auto">
                @foreach($results['errors'] as $err)
                    <p class="text-xs text-red-400 bg-red-500/10 rounded-lg px-3 py-2 border border-red-500/20">{{ $err }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Formulaire d'import Google Sheets --}}
        <div class="lg:col-span-1">
            <div class="glass-card rounded-2xl p-6 sticky top-6">
                <div class="flex items-center gap-3 mb-5 pb-5 border-b border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                        <i class="ti ti-table text-2xl text-emerald-400"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Google Sheets</h3>
                        <p class="text-xs text-slate-500">Import depuis votre feuille de tracking</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @if(!$isClient)
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-2">
                                <i class="ti ti-user-circle text-sm"></i> Client marchand *
                            </label>
                            <select wire:model="sheetsClientId"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none transition-all">
                                <option value="0">Sélectionner un client</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                            @error('sheetsClientId') 
                                <p class="text-red-400 text-xs mt-1.5 flex items-center gap-1">
                                    <i class="ti ti-alert-circle"></i> {{ $message }}
                                </p> 
                            @enderror
                        </div>
                    @endif
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-2">
                            <i class="ti ti-file-spreadsheet text-sm"></i> ID du Google Sheet *
                        </label>
                        <input wire:model="sheetsId" type="text" placeholder="1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgVE2upms"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none transition-all font-mono">
                        <p class="text-xs text-slate-500 mt-2 flex items-start gap-1.5">
                            <i class="ti ti-info-circle text-emerald-400 mt-0.5"></i>
                            <span>Trouvez l'ID dans l'URL : <br>
                            docs.google.com/spreadsheets/d/<strong class="text-emerald-400">[ID]</strong>/edit</span>
                        </p>
                        @error('sheetsId') 
                            <p class="text-red-400 text-xs mt-1.5 flex items-center gap-1">
                                <i class="ti ti-alert-circle"></i> {{ $message }}
                            </p> 
                        @enderror
                    </div>

                    <button wire:click="syncGoogleSheets" wire:loading.attr="disabled"
                        class="w-full py-3 bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-700 hover:to-emerald-600 text-white rounded-xl text-sm font-semibold transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/20 disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="syncGoogleSheets">
                            <i class="ti ti-refresh"></i> Synchroniser maintenant
                        </span>
                        <span wire:loading wire:target="syncGoogleSheets" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            Synchronisation...
                        </span>
                    </button>

                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                        <p class="text-xs text-slate-500 leading-relaxed">
                            <i class="ti ti-shield-check text-emerald-400"></i>
                            La synchronisation importe uniquement les nouvelles commandes et évite les doublons.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tableau des commandes récentes --}}
        <div class="lg:col-span-2">
            @if($recentOrders->count())
                <div class="glass-card rounded-2xl overflow-hidden">
                    <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">Commandes récentes</h3>
                            <p class="text-xs text-slate-500 mt-0.5">En attente de traitement par les closers</p>
                        </div>
                        <span class="px-3 py-1 bg-indigo-500/10 text-indigo-400 rounded-full text-xs font-semibold border border-indigo-500/20">
                            {{ $recentOrders->count() }} commande(s)
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                                    <th class="px-5 py-3">Commande</th>
                                    @if(!$isClient)
                                        <th class="px-5 py-3">Client</th>
                                    @endif
                                    <th class="px-5 py-3">Date</th>
                                    <th class="px-5 py-3">Client Final</th>
                                    <th class="px-5 py-3">Contact</th>
                                    <th class="px-5 py-3">Produit</th>
                                    <th class="px-5 py-3 text-right">Total</th>
                                    <th class="px-5 py-3 text-center">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                                @foreach($recentOrders as $order)
                                    @php
                                        $firstItem = $order->items->first();
                                        $productName = $firstItem ? ($firstItem->product?->name ?? '—') : '—';
                                        $qty = $firstItem ? ($firstItem->quantity ?? 1) : 1;
                                    @endphp
                                    <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                                        <td class="px-5 py-3">
                                            <span class="font-mono text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                        </td>
                                        @if(!$isClient)
                                            <td class="px-5 py-3">
                                                <span class="text-slate-400">{{ $order->client?->name ?? '—' }}</span>
                                            </td>
                                        @endif
                                        <td class="px-5 py-3">
                                            <span class="text-slate-500">{{ $order->created_at->format('d/m/Y') }}</span>
                                            <span class="text-slate-600 text-[10px] block">{{ $order->created_at->format('H:i') }}</span>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex flex-col">
                                                <span class="font-medium text-slate-900 dark:text-white">{{ $order->customer_name }}</span>
                                                <span class="text-slate-400 text-[10px]">{{ $order->customer_city ?? '—' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex flex-col">
                                                <span class="text-slate-400">{{ $order->customer_phone ?? '—' }}</span>
                                                <span class="text-slate-500 text-[10px] truncate max-w-[120px]">{{ $order->customer_address ?? '—' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-slate-400">{{ $productName }}</span>
                                                @if($qty > 1)
                                                    <span class="px-1.5 py-0.5 bg-slate-500/10 text-slate-400 rounded text-[10px] font-bold">×{{ $qty }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-5 py-3 text-right">
                                            <span class="text-emerald-400 font-bold whitespace-nowrap">{{ number_format($order->total, 0, ',', ' ') }} F</span>
                                        </td>
                                        <td class="px-5 py-3 text-center">
                                            <span class="inline-flex px-2 py-0.5 rounded-full border text-[10px] font-bold
                                                {{ $order->status === 'Nouvelle' ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' : 'bg-amber-500/10 text-amber-400 border-amber-500/20' }}">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="glass-card rounded-2xl p-12 text-center">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                        <i class="ti ti-shopping-cart-off text-4xl text-slate-400"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">Aucune commande récente</h3>
                    <p class="text-sm text-slate-500 mb-6">
                        Lancez une synchronisation pour importer vos commandes depuis Google Sheets.
                    </p>
                    <button wire:click="syncGoogleSheets" 
                        class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-all shadow-lg shadow-emerald-600/20">
                        <i class="ti ti-refresh"></i> Synchroniser maintenant
                    </button>
                </div>
            @endif
        </div>
    </div>

</div>
