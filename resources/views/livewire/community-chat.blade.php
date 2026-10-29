<div class="space-y-6" wire:poll.10s.visible>
    

    {{-- Main Messenger Layout (2 Columns) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 h-[650px]">

        {{-- ── LEFT SIDEBAR: Contact List (4 cols) ────────────────────────── --}}
        <div class="lg:col-span-4 glass-card rounded-2xl flex flex-col overflow-hidden h-full">
            
            {{-- Search contacts --}}
            <div class="p-4 border-b border-slate-200 dark:border-slate-800 space-y-3 shrink-0">
                <div class="relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input wire:model.live.debounce.300ms="searchContact" type="text" placeholder="Rechercher un membre ou client..."
                        class="w-full pl-8 pr-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                </div>
            </div>

            {{-- Channel & Contacts List --}}
            <div class="flex-1 overflow-y-auto p-3 space-y-1">
                
                {{-- Salon Général Channel Option --}}
                <button wire:click="selectRecipient(null)"
                    class="w-full text-left p-3 rounded-xl transition-all flex items-center gap-3 border
                        {{ is_null($selectedRecipientId)
                            ? 'bg-indigo-600/10 border-indigo-500/30 text-indigo-400 font-semibold'
                            : 'border-transparent text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-base shadow-md shrink-0">
                        <i class="ti ti-world"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold truncate text-slate-900 dark:text-white">Salon Général</span>
                            <span class="text-[9px] px-1.5 py-0.5 rounded bg-indigo-500/20 text-indigo-400 font-mono">Public</span>
                        </div>
                        <p class="text-[10px] text-slate-500 truncate mt-0.5">Discussion ouverte à tous</p>
                    </div>
                </button>

                <div class="pt-2 pb-1 px-3">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Discussions privées (1-à-1)</p>
                </div>

                @forelse($contacts as $contact)
                    @php
                        $isSelected = $selectedRecipientId === $contact->id;
                        $initials = collect(explode(' ', $contact->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
                        $gradients = ['from-blue-500 to-indigo-500', 'from-emerald-500 to-teal-500', 'from-purple-500 to-pink-500', 'from-amber-500 to-orange-500', 'from-sky-500 to-cyan-500'];
                        $gradient  = $gradients[$contact->id % count($gradients)];
                        $lastMsg   = $contact->last_message;
                    @endphp
                    <button wire:click="selectRecipient({{ $contact->id }})"
                        class="w-full text-left p-3 rounded-xl transition-all flex items-center gap-3 border
                            {{ $isSelected
                                ? 'bg-indigo-600/10 border-indigo-500/30 text-indigo-400 font-semibold'
                                : 'border-transparent text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white text-xs font-bold shadow-sm shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold truncate text-slate-900 dark:text-white">{{ $contact->name }}</span>
                                @if($lastMsg)
                                    <span class="text-[9px] text-slate-500">{{ $lastMsg->created_at->format('H:i') }}</span>
                                @endif
                            </div>
                            <div class="flex items-center justify-between gap-1 mt-0.5">
                                <p class="text-[10px] text-slate-500 truncate flex-1">
                                    @if($lastMsg)
                                        {{ $lastMsg->user_id === auth()->id() ? 'Vous : ' : '' }}{{ $lastMsg->message ?: ($lastMsg->attachment_name ? '📷 Fichier' : 'Performances') }}
                                    @else
                                        Démarrer une discussion...
                                    @endif
                                </p>
                                @if($contact->client)
                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-slate-200 dark:bg-slate-800 text-slate-400 shrink-0 font-medium">
                                        {{ $contact->client->name }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="py-8 text-center text-slate-500 text-xs">
                        <i class="ti ti-user-off text-2xl block mb-1 opacity-30"></i>
                        Aucun contact trouvé
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ── RIGHT MAIN AREA: Active Discussion Stream & Input (8 cols) ── --}}
        <div class="lg:col-span-8 glass-card rounded-2xl flex flex-col overflow-hidden h-full">

            {{-- Chat Header --}}
            <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-100/30 dark:bg-slate-900/30 shrink-0">
                <div class="flex items-center gap-3">
                    @if($selectedContact)
                        @php
                            $initials = collect(explode(' ', $selectedContact->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
                            $gradients = ['from-blue-500 to-indigo-500', 'from-emerald-500 to-teal-500', 'from-purple-500 to-pink-500', 'from-amber-500 to-orange-500'];
                            $gradient  = $gradients[$selectedContact->id % count($gradients)];
                        @endphp
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white text-xs font-bold shadow-md shrink-0">
                            {{ $initials }}
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                {{ $selectedContact->name }}
                                @if($selectedContact->client)
                                    <span class="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 text-[10px] font-medium rounded-full border border-indigo-500/20">
                                        {{ $selectedContact->client->name }}
                                    </span>
                                @endif
                            </h2>
                            <p class="text-[10px] text-slate-500">{{ $selectedContact->email }}</p>
                        </div>
                    @else
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-base shadow-md shrink-0">
                            <i class="ti ti-world"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 dark:text-white">Salon Général</h2>
                            <p class="text-[10px] text-slate-500">Canal public — visible par tous les membres de la communauté</p>
                        </div>
                    @endif
                </div>

                @if($selectedRecipientId)
                    <button wire:click="selectRecipient(null)" class="text-xs text-slate-400 hover:text-indigo-400 flex items-center gap-1 transition-colors">
                        <i class="ti ti-arrow-left"></i> Retour au salon
                    </button>
                @endif
            </div>

            {{-- Messages Scrollable Area --}}
            <div class="flex-1 p-5 overflow-y-auto space-y-4 flex flex-col-reverse bg-slate-50/50 dark:bg-slate-900/30">
                @forelse($messages->reverse() as $msg)
                    @php $isMe = $msg->user_id === auth()->id(); @endphp
                    <div class="flex gap-3 {{ $isMe ? 'flex-row-reverse' : '' }}">
                        <div class="w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 flex items-center justify-center text-xs font-bold text-slate-700 dark:text-slate-300 shrink-0">
                            {{ strtoupper(substr($msg->user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="max-w-[75%] space-y-1">
                            <div class="flex items-center gap-2 text-[10px] {{ $isMe ? 'justify-end' : '' }}">
                                <span class="font-bold text-slate-900 dark:text-white text-xs">
                                    {{ $msg->user->name ?? 'Utilisateur' }}
                                </span>
                                @if($msg->client)
                                    <span class="px-1.5 py-0.5 rounded bg-indigo-500/10 text-indigo-400 text-[9px] font-medium border border-indigo-500/20">
                                        {{ $msg->client->name }}
                                    </span>
                                @endif
                                <span class="text-slate-500">•</span>
                                <span class="text-slate-500">{{ $msg->created_at->format('H:i') }}</span>
                            </div>

                            <div class="p-3.5 rounded-2xl text-xs leading-relaxed {{ $isMe ? 'bg-indigo-600 text-white rounded-tr-none shadow-md shadow-indigo-900/10' : 'bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-tl-none border border-slate-200 dark:border-slate-700 shadow-sm' }}">
                                @if($msg->message)
                                    <p class="whitespace-pre-wrap">{{ $msg->message }}</p>
                                @endif

                                {{-- Pièce jointe --}}
                                @if($msg->attachment_path)
                                    <div class="mt-2 pt-2 border-t {{ $isMe ? 'border-white/20' : 'border-slate-200 dark:border-slate-700' }}">
                                        @if($msg->attachment_type === 'image')
                                            <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank" class="block">
                                                <img src="{{ Storage::url($msg->attachment_path) }}" alt="{{ $msg->attachment_name }}" class="max-w-full max-h-56 rounded-lg shadow">
                                            </a>
                                        @else
                                            <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank" download class="flex items-center gap-2 px-3 py-2 rounded-lg {{ $isMe ? 'bg-white/10 hover:bg-white/20' : 'bg-slate-100 dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800' }} transition-colors">
                                                <i class="ti ti-{{ $msg->attachment_type === 'pdf' ? 'file-type-pdf text-red-400' : 'file-text text-indigo-400' }} text-base"></i>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-[11px] font-medium truncate">{{ $msg->attachment_name }}</p>
                                                </div>
                                                <i class="ti ti-download text-xs"></i>
                                            </a>
                                        @endif
                                    </div>
                                @endif

                                {{-- Métriques de performance partagées --}}
                                @if($msg->shared_metrics)
                                    <div class="mt-3 pt-3 border-t {{ $isMe ? 'border-white/20' : 'border-slate-200 dark:border-slate-700' }} grid grid-cols-3 gap-2 text-center text-[10px]">
                                        <div class="p-2 rounded-lg {{ $isMe ? 'bg-white/10' : 'bg-slate-100 dark:bg-slate-900' }}">
                                            <span class="block font-bold text-xs">{{ $msg->shared_metrics['total_orders'] ?? 0 }}</span>
                                            <span class="opacity-80">Commandes</span>
                                        </div>
                                        <div class="p-2 rounded-lg {{ $isMe ? 'bg-white/10' : 'bg-slate-100 dark:bg-slate-900' }}">
                                            <span class="block font-bold text-xs">{{ $msg->shared_metrics['delivered_orders'] ?? 0 }}</span>
                                            <span class="opacity-80">Livrées</span>
                                        </div>
                                        <div class="p-2 rounded-lg {{ $isMe ? 'bg-white/10' : 'bg-slate-100 dark:bg-slate-900' }}">
                                            <span class="block font-bold text-xs">{{ $msg->shared_metrics['total_stock'] ?? 0 }}</span>
                                            <span class="opacity-80">Stock</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-16 text-slate-500 text-xs">
                        <i class="ti ti-messages text-4xl mb-2 block opacity-30"></i>
                        {{ $selectedContact ? "Aucun message échangé avec {$selectedContact->name} pour le moment. Envoyez le premier message !" : "Aucun message public dans le salon général. Soyez le premier à lancer la discussion !" }}
                    </div>
                @endforelse
            </div>

            {{-- Input Form --}}
            <form wire:submit.prevent="sendMessage" class="p-4 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-3 shrink-0">
                @if(auth()->check() && auth()->user()->isClient())
                    <div class="flex items-center gap-2">
                        <label class="flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input type="checkbox" wire:model="shareMetrics" class="rounded border-slate-300 dark:border-slate-700 text-indigo-600 focus:ring-indigo-500">
                            <i class="ti ti-chart-arrows-vertical text-indigo-400"></i> Partager mes performances (Commandes, Livraisons, Stock)
                        </label>
                    </div>
                @endif
                
                {{-- Prévisualisation pièce jointe --}}
                @if($attachment)
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-indigo-500/10 border border-indigo-500/20 rounded-lg">
                        <i class="ti ti-paperclip text-indigo-400 text-xs"></i>
                        <span class="text-xs text-indigo-400 flex-1 truncate">{{ $attachment->getClientOriginalName() }}</span>
                        <button type="button" wire:click="$set('attachment', null)" class="text-indigo-400 hover:text-indigo-200">
                            <i class="ti ti-x text-xs"></i>
                        </button>
                    </div>
                @endif

                <div class="flex gap-2">
                    <input type="text"
                        wire:model="message"
                        placeholder="{{ $selectedContact ? 'Envoyer un message à ' . $selectedContact->name . '...' : 'Écrivez votre message dans le salon général...' }}"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:ring-1 focus:ring-indigo-500 focus:outline-none transition-all">
                    
                    {{-- Joindre fichier --}}
                    <label class="px-3.5 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl text-xs transition-colors flex items-center justify-center cursor-pointer" title="Joindre un fichier">
                        <input type="file" wire:model="attachment" class="hidden" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt">
                        <i class="ti ti-paperclip text-sm"></i>
                    </label>

                    <button type="submit"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-xl text-xs transition-colors flex items-center gap-2 shadow-lg shadow-indigo-900/20">
                        <span>Envoyer</span>
                        <i class="ti ti-send text-xs"></i>
                    </button>
                </div>
                @error('message') <span class="text-xs text-red-400 block mt-1">{{ $message }}</span> @enderror
                @error('attachment') <span class="text-xs text-red-400 block mt-1">{{ $message }}</span> @enderror
            </form>

        </div>
    </div>
</div>

