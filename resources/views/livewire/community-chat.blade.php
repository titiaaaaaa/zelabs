<div class="space-y-6" wire:poll.5s>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-midnight-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-midnight-500/10 text-midnight-500 flex items-center justify-center text-2xl font-bold">
                <i class="ti ti-messages"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Chatbot & Communauté Marchands</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Échangez avec d'autres clients, partagez vos résultats et suivez l'activité générale.</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> En direct
        </span>
    </div>

    {{-- Chat Box --}}
    <div class="bg-white dark:bg-midnight-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col h-[600px]">
        
        {{-- Messages Scrollable Area --}}
        <div class="flex-1 p-6 overflow-y-auto space-y-4 flex flex-col-reverse">
            @forelse($messages->reverse() as $msg)
                @php $isMe = $msg->user_id === auth()->id(); @endphp
                <div class="flex gap-3 {{ $isMe ? 'flex-row-reverse' : '' }}">
                    <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-sm font-bold text-slate-700 dark:text-slate-300 shrink-0">
                        {{ strtoupper(substr($msg->user->name ?? 'C', 0, 2)) }}
                    </div>
                    <div class="max-w-[75%] space-y-1">
                        <div class="flex items-center gap-2 text-xs text-slate-400 {{ $isMe ? 'justify-end' : '' }}">
                            <span class="font-semibold text-slate-700 dark:text-slate-300">
                                {{ $msg->user->name ?? 'Utilisateur' }}
                            </span>
                            @if($msg->client)
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-[10px] font-medium text-slate-500">
                                    {{ $msg->client->name }}
                                </span>
                            @endif
                            <span>{{ $msg->created_at->format('H:i') }}</span>
                        </div>
                        
                        <div class="p-4 rounded-2xl text-sm leading-relaxed {{ $isMe ? 'bg-midnight-500 text-white rounded-tr-none' : 'bg-slate-100 dark:bg-slate-800/80 text-slate-900 dark:text-slate-100 rounded-tl-none border border-slate-200/50 dark:border-slate-700/50' }}">
                            <p class="whitespace-pre-wrap">{{ $msg->message }}</p>

                            @if($msg->shared_metrics)
                                <div class="mt-3 pt-3 border-t {{ $isMe ? 'border-white/20' : 'border-slate-200 dark:border-slate-700' }} grid grid-cols-3 gap-2 text-center text-xs">
                                    <div class="p-2 rounded-lg {{ $isMe ? 'bg-white/10' : 'bg-slate-200/50 dark:bg-slate-900/50' }}">
                                        <span class="block font-bold text-sm">{{ $msg->shared_metrics['total_orders'] ?? 0 }}</span>
                                        <span class="opacity-80 text-[10px]">Commandes</span>
                                    </div>
                                    <div class="p-2 rounded-lg {{ $isMe ? 'bg-white/10' : 'bg-slate-200/50 dark:bg-slate-900/50' }}">
                                        <span class="block font-bold text-sm">{{ $msg->shared_metrics['delivered_orders'] ?? 0 }}</span>
                                        <span class="opacity-80 text-[10px]">Livrées</span>
                                    </div>
                                    <div class="p-2 rounded-lg {{ $isMe ? 'bg-white/10' : 'bg-slate-200/50 dark:bg-slate-900/50' }}">
                                        <span class="block font-bold text-sm">{{ $msg->shared_metrics['total_stock'] ?? 0 }}</span>
                                        <span class="opacity-80 text-[10px]">Stock total</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-slate-400">
                    <i class="ti ti-messages text-4xl mb-2 block opacity-40"></i>
                    Aucun message pour le moment. Soyez le premier à partager votre activité !
                </div>
            @endforelse
        </div>

        {{-- Input Form --}}
        <form wire:submit.prevent="sendMessage" class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-midnight-950/50 space-y-3">
            @if(auth()->check() && auth()->user()->isClient())
                <div class="flex items-center gap-2">
                    <label class="flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400 cursor-pointer">
                        <input type="checkbox" wire:model="shareMetrics" class="rounded border-slate-300 dark:border-slate-700 text-midnight-500 focus:ring-midnight-500">
                        <i class="ti ti-chart-arrows-vertical text-midnight-500"></i> Partager mes performances (Commandes, Livraisons, Stock)
                    </label>
                </div>
            @endif
            <div class="flex gap-2">
                <input type="text"
                       wire:model="message"
                       placeholder="Écrivez votre message ou partagez vos résultats..."
                       class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-midnight-900 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:ring-2 focus:ring-midnight-500 focus:border-transparent transition-all">
                <button type="submit"
                        class="px-5 py-2.5 bg-midnight-500 hover:bg-midnight-600 text-white font-medium rounded-xl text-sm transition-colors flex items-center gap-2">
                    <span>Envoyer</span>
                    <i class="ti ti-send"></i>
                </button>
            </div>
            @error('message') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
        </form>

    </div>
</div>
