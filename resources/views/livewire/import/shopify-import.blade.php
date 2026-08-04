<div class="space-y-6">

    {{-- KPIs --}}
    <div class="grid grid-cols-3 gap-3">
        @foreach([
            ["Aujourd'hui", $stats['total_today'], 'ti-calendar-today', 'bg-indigo-500/10', 'text-indigo-400'],
            ['Nouvelles', $stats['new'], 'ti-sparkles', 'bg-blue-500/10', 'text-blue-400'],
            ['En attente', $stats['pending'], 'ti-clock', 'bg-amber-500/10', 'text-amber-400'],
        ] as [$label, $count, $icon, $bg, $text])
            <div class="glass-card p-3 md:p-4 rounded-2xl flex items-center gap-2 md:gap-4">
                <div class="w-9 h-9 md:w-11 md:h-11 rounded-xl {{ $bg }} flex items-center justify-center shrink-0">
                    <i class="ti {{ $icon }} text-base md:text-xl {{ $text }}"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] md:text-xs text-slate-500 font-medium truncate">{{ $label }}</p>
                    <p class="text-lg md:text-xl font-bold text-slate-900 dark:text-white">{{ $count }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Message résultat --}}
    @if($message)
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border
            {{ $msgStatus === 'success' ? 'border-emerald-500/20' : ($msgStatus === 'warning' ? 'border-amber-500/20' : 'border-red-500/20') }}">
            <i class="ti ti-{{ $msgStatus === 'success' ? 'circle-check text-emerald-400' : ($msgStatus === 'warning' ? 'alert-triangle text-amber-400' : 'alert-circle text-red-400') }} text-xl"></i>
            <span class="text-sm {{ $msgStatus === 'success' ? 'text-emerald-400' : ($msgStatus === 'warning' ? 'text-amber-400' : 'text-red-400') }}">{{ $message }}</span>
            <button wire:click="dismissMessage" class="ml-auto text-slate-500 hover:text-slate-900 dark:text-white"><i class="ti ti-x text-sm"></i></button>
        </div>
    @endif

    {{-- Résultats erreurs --}}
    @if($showResults && !empty($results['errors']))
        <div class="glass-card rounded-2xl p-5 border border-red-500/10">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3 flex items-center gap-2">
                <i class="ti ti-alert-triangle text-amber-400"></i> Erreurs d'import ({{ count($results['errors']) }})
            </h3>
            <div class="space-y-1 max-h-40 overflow-y-auto">
                @foreach($results['errors'] as $err)
                    <p class="text-xs text-red-400 bg-red-500/5 rounded-lg px-3 py-2">{{ $err }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ── Import CSV ─────────────────────────────────────────────────── --}}
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center shrink-0">
                    <i class="ti ti-file-spreadsheet text-xl text-purple-400"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Import CSV</h3>
                    <p class="text-[10px] text-slate-500">Importez des commandes depuis un fichier CSV</p>
                </div>
                <button wire:click="downloadTemplate"
                    class="ml-auto text-[10px] text-indigo-400 hover:text-indigo-300 flex items-center gap-1 px-2 py-1 border border-indigo-500/20 rounded-lg transition-all">
                    <i class="ti ti-download text-xs"></i> Modèle
                </button>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client *</label>
                    <select wire:model="csvClientId"
                        class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="0">Sélectionner</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Fichier CSV *</label>
                    <label class="block border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-indigo-500/50 rounded-xl p-6 text-center cursor-pointer transition-all">
                        <input wire:model="csvFile" type="file" accept=".csv,.txt" class="hidden">
                        <i class="ti ti-cloud-upload text-3xl text-slate-600 block mb-2"></i>
                        @if($csvFile)
                            <p class="text-sm text-indigo-400 font-medium">{{ $csvFile->getClientOriginalName() }}</p>
                            <p class="text-xs text-slate-500">{{ number_format($csvFile->getSize() / 1024, 1) }} KB</p>
                        @else
                            <p class="text-xs text-slate-400"><span class="text-indigo-400">Sélectionner</span> ou glisser-déposer</p>
                            <p class="text-[10px] text-slate-600 mt-1">CSV, max 10MB</p>
                        @endif
                    </label>
                </div>

                <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-3 border border-slate-200 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-500 uppercase mb-1.5">Colonnes attendues</p>
                    <p class="text-[10px] font-mono text-slate-400">customer_name, customer_phone, customer_address, customer_country, sku, quantity, <span class="text-slate-600">customer_city, notes, price</span></p>
                </div>

                <button wire:click="importCsv" wire:loading.attr="disabled"
                    class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-slate-900 dark:text-white rounded-xl text-sm font-semibold transition-all flex items-center justify-center gap-2 disabled:opacity-60">
                    <span wire:loading.remove wire:target="importCsv"><i class="ti ti-upload"></i> Importer</span>
                    <span wire:loading wire:target="importCsv" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>Importation...
                    </span>
                </button>
            </div>
        </div>

        {{-- ── Google Sheets ───────────────────────────────────────────────── --}}
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                    <i class="ti ti-table text-xl text-emerald-400"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Google Sheets</h3>
                    <p class="text-[10px] text-slate-500">Sync depuis votre tableau de tracking</p>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client *</label>
                    <select wire:model="sheetsClientId"
                        class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="0">Sélectionner</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('sheetsClientId') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">ID du Google Sheet *</label>
                    <input wire:model="sheetsId" type="text" placeholder="1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgVE2upms"
                        class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <p class="text-[10px] text-slate-600 mt-1">Trouvez-le dans l'URL : docs.google.com/spreadsheets/d/<strong class="text-slate-500">[ID]</strong>/edit</p>
                    @error('sheetsId') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Plage de cellules</label>
                    <input wire:model="sheetsRange" type="text" placeholder="A2:I1000"
                        class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    @error('sheetsRange') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <button wire:click="testSheetsConnection"
                        class="py-2 border border-emerald-500/20 text-emerald-400 rounded-xl text-xs font-semibold hover:bg-emerald-500/5 transition-all flex items-center justify-center gap-1.5">
                        <i class="ti ti-plug-connected"></i> Tester
                    </button>
                    <button wire:click="syncGoogleSheets" wire:loading.attr="disabled"
                        class="py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition-all flex items-center justify-center gap-1.5 disabled:opacity-60">
                        <span wire:loading.remove wire:target="syncGoogleSheets"><i class="ti ti-refresh"></i> Synchroniser</span>
                        <span wire:loading wire:target="syncGoogleSheets">En cours...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Shopify ───────────────────────────────────────────────────────── --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-brand-shopify text-xl text-green-400"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Synchronisation Shopify</h3>
                <p class="text-[10px] text-slate-500">Sync via API pour les boutiques configurées</p>
            </div>
            <button wire:click="$set('showSimulateModal', true)"
                class="ml-auto flex items-center gap-1.5 px-3 py-1.5 border border-slate-300 dark:border-slate-700 text-slate-400 hover:text-slate-900 dark:text-white text-xs font-medium rounded-lg transition-all">
                <i class="ti ti-test-pipe"></i> Simuler
            </button>
        </div>

        @if($shopifyClients->isEmpty())
            <div class="border-2 border-dashed border-slate-200 dark:border-slate-800 rounded-xl p-8 text-center">
                <i class="ti ti-link-off text-3xl text-slate-700 block mb-2"></i>
                <p class="text-sm text-slate-500">Aucune boutique Shopify configurée</p>
                <p class="text-xs text-slate-600 mt-1">Ajoutez l'URL et le token depuis la page <a href="{{ route('clients') }}" wire:navigate class="text-indigo-400 hover:underline">Clients</a></p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($shopifyClients as $sc)
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4 border border-slate-200 dark:border-slate-800 hover:border-green-500/20 transition-all">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $sc->name }}</p>
                                <p class="text-[10px] text-slate-500 truncate max-w-[160px]">{{ $sc->shopify_shop_url }}</p>
                            </div>
                            <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                        </div>
                        <button wire:click="syncShopify({{ $sc->id }})" wire:loading.attr="disabled"
                            class="w-full py-2 bg-green-600/10 hover:bg-green-600/20 border border-green-500/20 text-green-400 rounded-lg text-xs font-semibold transition-all flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="syncShopify({{ $sc->id }})"><i class="ti ti-refresh"></i> Synchroniser</span>
                            <span wire:loading wire:target="syncShopify({{ $sc->id }})">Sync...</span>
                        </button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Dernières commandes importées --}}
    @if($recentOrders->count())
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Commandes récentes — en attente de traitement</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                            <th class="px-5 py-3">N° Commande</th>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3">Nom Complet</th>
                            <th class="px-5 py-3">Téléphone</th>
                            <th class="px-5 py-3">Adresse</th>
                            <th class="px-5 py-3">Nom du Produit</th>
                            <th class="px-5 py-3">Prix U.</th>
                            <th class="px-5 py-3">Quantité</th>
                            <th class="px-5 py-3">Prix Total</th>
                            <th class="px-5 py-3 text-right">Statut ZLMS</th>
                            <th class="px-5 py-3">Commentaires / À Rappeler</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($recentOrders as $order)
                            @php
                                $firstItem = $order->items->first();
                                $productName = $firstItem ? ($firstItem->product?->name ?? '—') : '—';
                                $unitPrice = $firstItem ? ($firstItem->price ?? 0) : 0;
                                $qty = $firstItem ? ($firstItem->quantity ?? 1) : 1;
                                
                                // On extrait le commentaire / statut des notes si possible
                                $notes = $order->notes ?? '';
                                $agentComment = '—';
                                if (preg_match('/Commentaire Agent:\s*(.+?)(?=\n|$)/is', $notes, $matches)) {
                                    $agentComment = $matches[1];
                                }
                            @endphp
                            <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                                <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">{{ $order->customer_name }}</td>
                                <td class="px-5 py-3 text-slate-400">{{ $order->customer_phone ?? '—' }}</td>
                                <td class="px-5 py-3 text-slate-400 truncate max-w-[150px]">{{ $order->customer_address ?? '—' }}</td>
                                <td class="px-5 py-3 text-slate-400">{{ $productName }}</td>
                                <td class="px-5 py-3 text-slate-400">{{ number_format($unitPrice, 0, ',', ' ') }}</td>
                                <td class="px-5 py-3 text-slate-400">{{ $qty }}</td>
                                <td class="px-5 py-3 text-emerald-400 font-medium">{{ number_format($order->total, 0, ',', ' ') }}</td>
                                <td class="px-5 py-3 text-right">
                                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold
                                        {{ $order->status === 'Nouvelle' ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' : 'bg-amber-500/10 text-amber-400 border-amber-500/20' }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-400">{{ $agentComment }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Modal Simulation Shopify --}}
    @if($showSimulateModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showSimulateModal', false)"></div>
            <div class="relative w-full max-w-md glass-card rounded-2xl p-6 shadow-2xl z-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Simuler des commandes Shopify</h2>
                    <button wire:click="$set('showSimulateModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <p class="text-xs text-slate-400 mb-5">Génère des commandes de test réalistes sans connexion API. Utile pour les démonstrations.</p>
                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client marchand *</label>
                        <select wire:model="simulateClientId"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <option value="0">Sélectionner</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('simulateClientId') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nombre de commandes (1–50)</label>
                        <input wire:model="simulateCount" type="number" min="1" max="50"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showSimulateModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="simulateShopify"
                        class="flex-1 py-2.5 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-medium transition-all">
                        Générer
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
