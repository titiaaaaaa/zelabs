<div class="space-y-6" wire:poll.30s.visible>

    {{-- Header --}}
    <div class="glass-card rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-midnight-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-headset text-xl text-midnight-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Vue d'ensemble des commandes gérées par chaque agent de closing.</p>
            </div>
        </div>

        <div class="relative w-full sm:w-72">
            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
            <input wire:model.live.debounce.300ms="search" type="text"
                placeholder="Rechercher un closeur..."
                class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-indigo-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-headset text-xl text-indigo-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Closeurs</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['closers'] }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-purple-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-phone-calling text-xl text-purple-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">En closing</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['closing'] }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-circle-check text-xl text-emerald-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Confirmées</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['confirmed'] }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-truck-delivery text-xl text-blue-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Abouties au livreur</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['delivered'] }}</p>
            </div>
        </div>
    </div>

    {{-- Tableau des closeurs --}}
    <div class="bg-white dark:bg-midnight-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="ti ti-table text-slate-400"></i>
            Performance par closeur
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-4">Closeur</th>
                        <th class="py-3 px-4 text-center">En cours de closing</th>
                        <th class="py-3 px-4 text-center">Confirmées</th>
                        <th class="py-3 px-4 text-center">Abouties au livreur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-300">
                    @forelse($closers as $closer)
                        @php
                            $initials = collect(explode(' ', $closer->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-xs shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $closer->name }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $closer->email }}</p>
                                    </div>
                                    @if($closer->status !== \App\Models\User::STATUS_ACTIVE)
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-500/10 text-slate-400">Inactif</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-500/10 text-purple-500 border border-purple-500/20">
                                    <i class="ti ti-phone-calling text-[10px]"></i> {{ $closer->closing_count }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-500 border border-emerald-500/20">
                                    <i class="ti ti-circle-check text-[10px]"></i> {{ $closer->confirmed_count }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-500/10 text-blue-500 border border-blue-500/20">
                                    <i class="ti ti-truck-delivery text-[10px]"></i> {{ $closer->delivered_count }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400">
                                <i class="ti ti-headset text-4xl block mb-2 opacity-20"></i>
                                Aucun closeur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
