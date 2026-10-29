<div class="relative" x-data="{ open: @entangle('open') }">

    {{-- Bouton cloche --}}
    <button wire:click="toggle"
        class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all relative">
        <i class="ti ti-bell text-xl"></i>
        @if($unreadCount > 0)
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-midnight-950 animate-pulse"></span>
        @endif
    </button>

    {{-- Panneau notifications --}}
    <div x-show="open"
        @click.away="open = false; $wire.open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 top-12 w-96 glass-card rounded-2xl shadow-2xl shadow-black/50 z-[200] overflow-hidden border border-slate-300 dark:border-slate-700/50"
        style="display:none;">

        {{-- Header --}}
        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Notifications</h3>
                @if($unreadCount > 0)
                    <span class="px-1.5 py-0.5 bg-red-500/20 text-red-400 text-[10px] font-bold rounded-full">{{ $unreadCount }}</span>
                @endif
            </div>
            @if($unreadCount > 0)
                <button wire:click="markAllRead" class="text-[10px] text-indigo-400 hover:text-indigo-300 transition-colors">
                    Tout marquer lu
                </button>
            @endif
        </div>

        {{-- Liste --}}
        <div class="max-h-[420px] overflow-y-auto divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($notifications as $notif)
                @php
                    $data  = $notif->data;
                    $read  = !is_null($notif->read_at);
                    $color = $data['color'] ?? 'blue';
                    $icon  = $data['icon'] ?? 'ti-bell';
                @endphp
                <div class="px-5 py-4 flex items-start gap-3 {{ $read ? 'opacity-60' : 'bg-slate-800/20' }} hover:bg-slate-200 dark:hover:bg-slate-800/30 transition-colors group">
                    <div class="w-9 h-9 rounded-xl bg-{{ $color }}-500/10 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="ti {{ $icon }} text-{{ $color }}-400 text-base"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-slate-900 dark:text-white leading-snug">
                            {{ $data['order_ref'] ?? '' }} - {{ $data['customer_name'] ?? '' }}
                        </p>
                        <p class="text-[10px] text-slate-400 mt-0.5">
                            <span class="line-through text-slate-600">{{ $data['old_status'] ?? '' }}</span>
                            <i class="ti ti-arrow-right text-[9px] mx-1"></i>
                            <span class="text-{{ $color }}-400 font-medium">{{ $data['new_status'] ?? '' }}</span>
                        </p>
                        @if(!empty($data['changed_by']))
                            <p class="text-[10px] text-slate-600 mt-0.5">par {{ $data['changed_by'] }}</p>
                        @endif
                        <p class="text-[10px] text-slate-600 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex flex-col gap-1 opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                        @if(!$read)
                            <button wire:click="markRead('{{ $notif->id }}')"
                                class="p-1 text-slate-500 hover:text-indigo-400 rounded" title="Marquer lu">
                                <i class="ti ti-check text-xs"></i>
                            </button>
                        @endif
                        <button wire:click="deleteNotification('{{ $notif->id }}')"
                            class="p-1 text-slate-500 hover:text-red-400 rounded" title="Supprimer">
                            <i class="ti ti-x text-xs"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="px-5 py-12 text-center">
                    <i class="ti ti-bell-off text-3xl text-slate-700 block mb-2"></i>
                    <p class="text-xs text-slate-500">Aucune notification</p>
                </div>
            @endforelse
        </div>

        {{-- Footer --}}
        @if($notifications->count() > 0)
            <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800 text-center">
                <p class="text-[10px] text-slate-600">{{ $notifications->count() }} notification(s) affichée(s)</p>
            </div>
        @endif
    </div>
</div>
