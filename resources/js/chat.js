export function chatThread() {
    return {
        observer: null,
        frame: null,
        lastId: 0,
        readThrough: 0,
        atBottom: true,
        loadingOlder: false,
        newBelow: false,
        requestError: '',

        init() {
            this.$nextTick(() => {
                this.observer = new MutationObserver(() => this.messagesChanged());
                this.observer.observe(this.$refs.messages, { childList: true, subtree: true });
                this.lastId = this.lastMessageId();
                this.jumpToLatest();
            });
        },

        destroy() {
            this.observer?.disconnect();
            cancelAnimationFrame(this.frame);
        },

        lastMessageId() {
            const messages = this.$refs.messages?.querySelectorAll('[data-message-id]');
            return Number(messages?.[messages.length - 1]?.dataset.messageId ?? 0);
        },

        messagesChanged() {
            const latestId = this.lastMessageId();
            if (latestId === this.lastId || this.loadingOlder) return;

            this.lastId = latestId;
            if (this.atBottom) this.jumpToLatest();
            else this.newBelow = true;
        },

        jumpToLatest() {
            cancelAnimationFrame(this.frame);
            this.frame = requestAnimationFrame(() => {
                const list = this.$refs.messages;
                if (!list) return;

                list.scrollTop = list.scrollHeight;
                this.updateScroll();
            });
        },

        updateScroll() {
            const list = this.$refs.messages;
            this.atBottom = list.scrollHeight - list.scrollTop - list.clientHeight < 32;
            if (this.atBottom) {
                this.newBelow = false;
                this.syncRead();
            }
        },

        async syncRead() {
            const latestId = this.lastMessageId();
            if (!this.atBottom || document.hidden || !document.hasFocus() || latestId <= this.readThrough) return;

            const previous = this.readThrough;
            this.readThrough = latestId;
            try {
                await this.$wire.markRead(this.$el.dataset.kind, Number(this.$el.dataset.participant), latestId);
            } catch {
                if (this.readThrough === latestId) this.readThrough = previous;
            }
        },

        async loadOlder() {
            const list = this.$refs.messages;
            const previousHeight = list.scrollHeight;
            const previousTop = list.scrollTop;
            this.loadingOlder = true;
            this.requestError = '';

            try {
                await this.$wire.loadOlder();
                await this.$nextTick();
                list.scrollTop = previousTop + list.scrollHeight - previousHeight;
            } catch {
                this.requestError = window.TeamUpMessages.historyError;
            } finally {
                this.loadingOlder = false;
                this.messagesChanged();
            }
        },

        async send() {
            this.requestError = '';
            try {
                await this.$wire.sendMessage();
            } catch {
                this.requestError = window.TeamUpMessages.sendError;
            }
        },
    };
}
