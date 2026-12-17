<div data-teamup-chat wire:poll.12s.visible="refreshChat" class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-ink">{{ __('Chat') }}</h1>
    </header>

    <p wire:offline class="rounded-xl border border-warning bg-warning-soft p-3 text-sm text-warning" role="status">
        {{ __('You are offline. Messages will refresh when you reconnect.') }}
    </p>
    @error('thread')
        <p class="rounded-xl border border-danger-line bg-danger-soft p-3 text-sm text-danger" role="alert">{{ $message }}</p>
    @enderror

    <div class="grid min-w-0 overflow-hidden rounded-2xl border border-line bg-surface shadow-sm md:grid-cols-3">
        <aside aria-label="{{ __('Conversations') }}" @class([
            'min-w-0 border-line md:border-r', 'hidden md:block' => $participant,
        ])>
            <div class="space-y-3 border-b border-line p-4">
                <h2 class="font-semibold text-ink">{{ __('Conversations') }}</h2>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-3 text-sm text-ink-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" maxlength="100"
                        aria-label="{{ __('Search conversations, people or teams') }}" placeholder="{{ __('Search conversations') }}"
                        class="w-full rounded-xl border border-line-strong bg-surface-muted py-2.5 pr-3 pl-9 text-sm text-ink placeholder:text-ink-muted focus:border-accent">
                </div>
                <div class="flex flex-wrap gap-1" role="group" aria-label="{{ __('Filter conversations') }}">
                    @foreach (['all' => __('All'), 'direct' => __('Direct'), 'teams' => __('Teams'), 'unread' => __('Unread')] as $value => $label)
                        <button type="button" wire:click="$set('filter', '{{ $value }}')"
                            aria-pressed="{{ $filter === $value ? 'true' : 'false' }}"
                            @class([
                                'rounded-full px-3 py-1.5 text-xs font-semibold transition-colors',
                                'bg-accent-tint text-accent' => $filter === $value,
                                'text-ink-muted hover:bg-surface-muted hover:text-ink' => $filter !== $value,
                            ])>{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <div class="max-h-[min(60dvh,34rem)] overflow-y-auto md:max-h-[32rem]" aria-label="{{ __('Conversation results') }}">
                <p wire:loading wire:target="search,filter,selectConversation"
                    class="px-4 pt-3 text-xs text-ink-muted" role="status">{{ __('Loading conversations…') }}</p>

                @forelse ($inbox as $thread)
                    @php($active = $kind === $thread->kind && $participantId === (int) $thread->id)
                    <button type="button" wire:key="thread-{{ $thread->kind }}-{{ $thread->id }}"
                        wire:click="selectConversation('{{ $thread->kind }}', {{ $thread->id }})"
                        wire:loading.attr="disabled" wire:target="selectConversation"
                        aria-pressed="{{ $active ? 'true' : 'false' }}"
                        @class([
                            'flex w-full items-center gap-3 border-b border-line px-4 py-3 text-left transition-colors focus-visible:outline-offset-[-2px]',
                            'bg-accent-soft' => $active, 'hover:bg-surface-muted' => !$active,
                        ])>
                        <x-chat.avatar :name="$thread->name" :avatar="$thread->avatar" :team="$thread->kind !== 'direct'" />
                        <span class="min-w-0 flex-1">
                            <span class="flex items-center justify-between gap-2">
                                <span class="truncate text-sm font-semibold text-ink">{{ $thread->name }}</span>
                                @if ($thread->created_at)
                                    @php($sentAt = \Illuminate\Support\Carbon::parse($thread->created_at))
                                    <time datetime="{{ $sentAt->toISOString() }}" class="shrink-0 text-[11px] text-ink-muted">
                                        {{ $sentAt->isToday() ? $sentAt->format('H:i') : $sentAt->format('d M') }}
                                    </time>
                                @endif
                            </span>
                            <span class="mt-1 flex items-center justify-between gap-2">
                                <span class="truncate text-xs {{ $thread->unread ? 'font-semibold text-ink' : 'text-ink-muted' }}">
                                    @if ($thread->message !== null)
                                        {{ (int) $thread->sender_id === $viewer->id ? __('You: ') : '' }}{{ $thread->message }}
                                    @else
                                        {{ __('Team conversation') }}
                                    @endif
                                </span>
                                @if ($thread->unread)
                                    <span class="shrink-0 rounded-full bg-primary px-2 py-0.5 text-[10px] font-bold text-on-primary">
                                        <span class="sr-only">{{ __('Unread messages:') }}</span> {{ $thread->unread > 99 ? '99+' : $thread->unread }}
                                    </span>
                                @endif
                            </span>
                        </span>
                    </button>
                @empty
                    <p class="p-4 text-sm text-ink-muted">
                        {{ $filter === 'unread' ? __('You’re all caught up.') : __('No conversations found. Search for a member to start a chat.') }}
                    </p>
                @endforelse

                @if ($hasMoreConversations)
                    <button type="button" wire:click="loadMoreConversations" wire:loading.attr="disabled"
                        class="m-4 text-xs font-semibold text-accent hover:underline">{{ __('Load more conversations') }}</button>
                @endif

                @if ($contacts->isNotEmpty())
                    <h3 class="border-t border-line px-4 pt-3 text-xs font-semibold text-ink-muted">{{ __('Start a conversation') }}</h3>
                    @foreach ($contacts as $contact)
                        <button type="button" wire:key="contact-{{ $contact->id }}"
                            wire:click="selectConversation('direct', {{ $contact->id }})" wire:loading.attr="disabled"
                            wire:target="selectConversation"
                            class="flex w-full items-center gap-3 px-4 py-3 text-left text-sm font-semibold text-ink hover:bg-surface-muted focus-visible:outline-offset-[-2px]">
                            <x-chat.avatar :name="$contact->name" :avatar="$contact->avatar" />
                            <span class="truncate">{{ $contact->name }}</span>
                        </button>
                    @endforeach
                @endif

                @if ($ownerTeams->isNotEmpty())
                    <details wire:ignore.self class="border-t border-line px-4 py-3">
                        <summary class="cursor-pointer rounded-lg text-xs font-semibold text-accent">{{ __('Start a chat between teams') }}</summary>
                        <div class="mt-3 space-y-3">
                            <label for="chat-source-team" class="block text-xs font-semibold text-ink-secondary">{{ __('Send as') }}</label>
                            <select id="chat-source-team" wire:model.live.number="sourceTeamId"
                                class="w-full rounded-xl border border-line-strong bg-surface-muted px-2 py-2 text-sm text-ink">
                                @foreach ($ownerTeams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                            @forelse ($matchingTeams as $team)
                                <button type="button" wire:key="opponent-{{ $team->id }}" wire:click="startTeamChat({{ $team->id }})"
                                    wire:loading.attr="disabled" wire:target="startTeamChat"
                                    class="flex w-full items-center gap-2 rounded-xl px-2 py-2 text-left text-sm font-semibold text-ink hover:bg-accent-soft">
                                    <i class="fa-solid fa-people-group text-accent" aria-hidden="true"></i>
                                    <span class="truncate">{{ $team->name }}</span>
                                </button>
                            @empty
                                <p class="text-xs text-ink-muted">{{ mb_strlen(trim($search)) < 2 ? __('Search for another team above.') : __('No other teams match your search.') }}</p>
                            @endforelse
                            @error('teamChat')
                                <p class="text-xs text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </details>
                @endif
            </div>
        </aside>

        @if ($participant)
            <section wire:key="conversation-{{ $kind }}-{{ $participantId }}"
                x-data="teamupChatThread" @chat-sent.window="jumpToLatest()"
                @focus.window="syncRead()" @visibilitychange.document="syncRead()"
                data-kind="{{ $kind }}" data-participant="{{ $participantId }}"
                class="flex h-[min(36rem,calc(100dvh-11rem))] min-h-80 min-w-0 flex-col md:col-span-2"
                aria-label="Conversation with {{ $participant->name }}">
                <header class="flex items-center gap-3 border-b border-line p-3 sm:p-4">
                    <button type="button" wire:click="closeConversation" aria-label="{{ __('Back to conversations') }}"
                        class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-accent hover:bg-accent-soft md:hidden">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    </button>
                    <x-chat.avatar :name="$participant->name" :avatar="$participant->avatar" :team="$kind !== 'direct'" />
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold text-ink">{{ $participant->name }}</h2>
                        <p class="text-xs text-ink-muted">{{ match ($kind) {
                            'team' => __('Team chat'),
                            'team-pair' => __('Inter-team chat'),
                            default => __('Direct message'),
                        } }}</p>
                    </div>
                </header>

                <div class="relative flex min-h-0 flex-1 flex-col">
                    <div x-ref="messages" @scroll.passive="updateScroll()" tabindex="0" role="log"
                        aria-label="{{ __('Messages') }}" aria-live="polite" aria-relevant="additions"
                        class="flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 focus-visible:outline-offset-[-2px]">
                        @if ($hasOlder)
                            <div class="text-center">
                                <button type="button" @click="loadOlder()" :disabled="loadingOlder"
                                    class="rounded-xl bg-accent-soft px-3 py-2 text-xs font-semibold text-accent hover:bg-accent-tint disabled:opacity-70">
                                    <span data-loading="{{ __('Loading…') }}" data-ready="{{ __('Load earlier messages') }}" x-text="loadingOlder ? $el.dataset.loading : $el.dataset.ready">{{ __('Load earlier messages') }}</span>
                                </button>
                            </div>
                        @endif

                        @forelse ($messages as $chatMessage)
                            @php($mine = $chatMessage->sender_id === $viewer->id)
                            @php($senderName = $chatMessage->sender?->name ?? __('Former member'))
                            <article wire:key="message-{{ $chatMessage->id }}" data-message-id="{{ $chatMessage->id }}"
                                @class(['flex items-end gap-2', 'justify-end' => $mine])>
                                @if (!$mine && $kind !== 'direct')
                                    <x-chat.avatar :name="$senderName" :avatar="$chatMessage->sender?->avatar" class="max-h-8 max-w-8" />
                                @endif
                                <div @class(['min-w-0 max-w-[85%] sm:max-w-[75%]', 'text-right' => $mine])>
                                    @if (!$mine && $kind !== 'direct')
                                        <p class="mb-1 text-xs font-semibold text-accent">{{ $senderName }}</p>
                                    @endif
                                    <p @class([
                                        'rounded-2xl px-3 py-2 text-left text-sm wrap-anywhere whitespace-pre-wrap',
                                        'rounded-br-sm bg-primary text-on-primary' => $mine,
                                        'rounded-bl-sm bg-surface-muted text-ink' => !$mine,
                                    ])>{{ $chatMessage->message }}</p>
                                    <div class="mt-1 text-[11px] text-ink-muted">
                                        <time datetime="{{ $chatMessage->created_at->toISOString() }}">{{ $chatMessage->created_at->format('d/m/Y H:i') }}</time>
                                        @if ($mine)
                                            <span class="ml-1 {{ $chatMessage->read_at ? 'font-semibold text-accent' : '' }}">
                                                {{ $chatMessage->read_at ? __('Read') : __('Sent') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="py-16 text-center text-sm text-ink-muted">{{ __('No messages yet. Send the first one.') }}</p>
                        @endforelse
                    </div>
                    <button type="button" x-cloak x-show="newBelow" @click="jumpToLatest()"
                        class="absolute bottom-3 left-1/2 -translate-x-1/2 rounded-full bg-primary px-4 py-2 text-xs font-semibold text-on-primary shadow-lg">
                        {{ __('New messages') }} <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    </button>
                </div>

                <form @submit.prevent="send()" class="border-t border-line p-3 sm:p-4">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <input type="text" wire:model="newMessage" maxlength="5000" aria-label="{{ __('Message') }}"
                            placeholder="{{ __('Type a message…') }}" autocomplete="off"
                            class="min-w-0 flex-1 rounded-xl border border-line-strong bg-surface-muted px-3 py-2.5 text-base text-ink placeholder:text-ink-muted focus:border-accent sm:text-sm">
                        <button type="submit" aria-label="{{ __('Send message') }}" wire:loading.attr="disabled" wire:target="sendMessage"
                            class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-primary text-on-primary transition-colors hover:bg-primary-hover disabled:opacity-70">
                            <i wire:loading.remove wire:target="sendMessage" class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                            <i wire:loading wire:target="sendMessage" class="fa-solid fa-spinner animate-spin" aria-hidden="true"></i>
                        </button>
                    </div>
                    <p x-cloak x-show="requestError" x-text="requestError" class="mt-2 text-xs text-danger" role="alert"></p>
                    @error('newMessage')
                        <p class="mt-2 text-xs text-danger" role="alert">{{ $message }}</p>
                    @enderror
                    <p wire:loading wire:target="sendMessage" role="status" class="mt-2 text-xs text-ink-muted">{{ __('Sending…') }}</p>
                </form>
            </section>
        @else
            <section class="hidden min-h-[32rem] flex-col items-center justify-center p-8 text-center md:col-span-2 md:flex">
                <span class="mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-accent-soft text-2xl text-accent">
                    <i class="fa-regular fa-message" aria-hidden="true"></i>
                </span>
                <h2 class="text-lg font-semibold text-ink">{{ __('Your messages') }}</h2>
                <p class="mt-2 text-sm text-ink-muted">
                    {{ $participantId ? __('This conversation is unavailable. Select another one to continue.') : __('Choose a conversation or search for a member to message.') }}
                </p>
            </section>
        @endif
    </div>
</div>
