import Quill from 'quill';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('quillEditor', () => ({
        init() {
            const quill = new Quill(this.$el, {
                theme: 'snow',
                modules: {
                    toolbar: this.$el.dataset.toolbar ? `#${this.$el.dataset.toolbar}` : undefined,
                },
                placeholder: this.$el.dataset.placeholder ?? '',
            });

            // Keep the Quill instance off Alpine's reactive state.
            this.$el._quill = quill;

            quill.on('text-change', (delta, previous, source) => {
                if (source !== 'user') {
                    return;
                }

                const html = quill.getText().trim() === '' ? '' : quill.getSemanticHTML();

                // Deferred set: no request per keystroke, the value ships with the next action.
                this.$wire.set(this.$el.dataset.property, html, false);
            });
        },
        setContent(html) {
            const quill = this.$el._quill;

            if (!html) {
                quill.setText('', 'silent');
                return;
            }

            quill.setContents([], 'silent');
            quill.clipboard.dangerouslyPasteHTML(html, 'silent');
        },
        clear() {
            this.$el._quill.setText('', 'silent');
        },
        destroy() {
            this.$el._quill = null;
        },
    }));
});
