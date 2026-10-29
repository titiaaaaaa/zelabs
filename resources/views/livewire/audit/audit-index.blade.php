<div class="space-y-6">

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['Total', $stats['total'], 'ti-list', 'bg-slate-500/10', 'text-slate-900 dark:text-white'],
            ["Aujourd'hui", $stats['today'], 'ti-calendar-today', 'bg-indigo-500/10', 'text-indigo-400'],
            ['Créations', $stats['creates'], 'ti-plus', 'bg-emerald-500/10', 'text-emerald-400'],
            ['Modifications', $stats['updates'], 'ti-pencil', 'bg-blue-500/10', 'text-blue-400'],
        ] as [$label, $count, $icon, $bg, $text])
            <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl {{ $bg }} flex items-center justify-center shrink-0">
                    <i class="ti {{ $icon }} text-xl {{ $text }}"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">{{ $label }}</p>
                    <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($count) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Filtres + tableau --}}
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center flex-wrap gap-3">
            <div class="relative w-full md:w-56">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Utilisateur..."
                    class="w-full pl-9 pr-4 py-2 bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
            </div>

            <select wire:model.live="actionFilter"
                class="w-full md:w-auto bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <option value="">Toutes les actions</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}">{{ ucfirst($action) }}</option>
                @endforeach
            </select>

            <select wire:model.live="userFilter"
                class="w-full md:w-auto bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <option value="">Tous les utilisateurs</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <input wire:model.live="dateFrom" type="date"
                    class="flex-1 md:flex-none bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <span class="text-slate-500 text-xs shrink-0">&rarr;</span>
                <input wire:model.live="dateTo" type="date"
                    class="flex-1 md:flex-none bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Date / Heure</th>
                        <th class="px-5 py-3">Utilisateur</th>
                        <th class="px-5 py-3">Action</th>
                        <th class="px-5 py-3">Modèle</th>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3 text-right">Détail</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 text-slate-400">
                                <p>{{ $log->created_at->format('d/m/Y') }}</p>
                                <p class="text-[10px] text-slate-600">{{ $log->created_at->format('H:i:s') }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-md bg-gradient-to-tr from-midnight-500 to-indigo-600 flex items-center justify-center text-slate-900 dark:text-white font-bold text-[9px] shrink-0">
                                        {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-slate-900 dark:text-white">{{ $log->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $this->getActionColor($log->action) }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-slate-400">{{ $this->getModelLabel($log->auditable_type) }}</td>
                            <td class="px-5 py-3 font-mono text-indigo-400">#{{ $log->auditable_id }}</td>
                            <td class="px-5 py-3 text-right">
                                @if(!empty($log->old_values) || !empty($log->new_values))
                                    <button wire:click="viewDetail({{ $log->id }})"
                                        class="p-1.5 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                                        <i class="ti ti-eye text-sm"></i>
                                    </button>
                                @else
                                    <span class="text-slate-700">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-list text-4xl block mb-2 opacity-20"></i>
                                Aucune entrée trouvée
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $logs->firstItem() }}–{{ $logs->lastItem() }} sur {{ $logs->total() }}</span>
                <div class="flex gap-2">
                    @if(!$logs->onFirstPage())
                        <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    @endif
                    @if($logs->hasMorePages())
                        <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Détail --}}
    @if($showDetail && $selectedLog)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showDetail', false)"></div>
            <div class="relative w-full max-w-xl sm:max-w-2xl glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 max-h-[85vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Détail de l'action</h2>
                        <p class="text-xs text-slate-500">{{ $selectedLog->created_at->format('d/m/Y à H:i:s') }} · {{ $selectedLog->user->name }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $this->getActionColor($selectedLog->action) }}">
                        {{ $selectedLog->action }}
                    </span>
                    <button wire:click="$set('showDetail', false)" class="ml-3 p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl px-4 py-3 mb-5 text-xs text-slate-400">
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $this->getModelLabel($selectedLog->auditable_type) }}</span>
                    · ID #{{ $selectedLog->auditable_id }}
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if(!empty($selectedLog->old_values))
                        <div>
                            <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Avant</p>
                            <div class="bg-red-500/5 border border-red-500/10 rounded-xl p-4 space-y-1.5">
                                @foreach($selectedLog->old_values as $key => $val)
                                    <div class="flex items-start gap-2 text-xs">
                                        <span class="text-slate-500 font-mono shrink-0 w-32 truncate">{{ $key }}</span>
                                        <span class="text-red-300">{{ is_array($val) ? json_encode($val) : $val }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($selectedLog->new_values))
                        <div>
                            <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Après</p>
                            <div class="bg-emerald-500/5 border border-emerald-500/10 rounded-xl p-4 space-y-1.5">
                                @foreach($selectedLog->new_values as $key => $val)
                                    <div class="flex items-start gap-2 text-xs">
                                        <span class="text-slate-500 font-mono shrink-0 w-32 truncate">{{ $key }}</span>
                                        <span class="text-emerald-300">{{ is_array($val) ? json_encode($val) : $val }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <button wire:click="$set('showDetail', false)"
                    class="w-full mt-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                    Fermer
                </button>
            </div>
        </div>
    @endif
</div>
