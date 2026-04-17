/**
 * AuraAccess v2.0 - Alpine.js Logic
 * Developed by ArcadigHub
 */
document.addEventListener('alpine:init', () => {
    Alpine.data('accessibilitySystem', () => ({
        settings: {
            fontScale: parseFloat(localStorage.getItem('acc-font-scale')) || 1,
            underlineLinks: localStorage.getItem('acc-underline-links') === 'true',
            grayscale: localStorage.getItem('acc-grayscale') === 'true',
            invert: localStorage.getItem('acc-invert') === 'true',
            highContrast: localStorage.getItem('acc-high-contrast') === 'true',
            readableFont: localStorage.getItem('acc-readable-font') === 'true',
            spellEnabled: localStorage.getItem('acc-spell-enabled') === 'true',
            bigCursor: localStorage.getItem('acc-big-cursor') === 'true',
            stopAnimations: localStorage.getItem('acc-stop-animations') === 'true',
            highlightHeadings: localStorage.getItem('acc-highlight-headings') === 'true',
            dyslexiaFont: localStorage.getItem('acc-dyslexia-font') === 'true',
            lineHeight: parseFloat(localStorage.getItem('acc-line-height')) || 1.5,
            letterSpacing: parseFloat(localStorage.getItem('acc-letter-spacing')) || 0,
            readingGuide: localStorage.getItem('acc-reading-guide') === 'true'
        },
        guideY: 0,
        
        updateSetting(key, value) {
            this.settings[key] = value;
            const storageKey = 'acc-' + key.replace(/[A-Z]/g, letter => `-${letter.toLowerCase()}`);
            localStorage.setItem(storageKey, value);
        },
        
        resetSettings() {
            this.settings = {
                fontScale: 1,
                underlineLinks: false,
                grayscale: false,
                invert: false,
                highContrast: false,
                readableFont: false,
                spellEnabled: false,
                bigCursor: false,
                stopAnimations: false,
                highlightHeadings: false,
                dyslexiaFont: false,
                lineHeight: 1.5,
                letterSpacing: 0,
                readingGuide: false
            };
            Object.keys(this.settings).forEach(key => {
                const storageKey = 'acc-' + key.replace(/[A-Z]/g, letter => `-${letter.toLowerCase()}`);
                localStorage.removeItem(storageKey);
            });
        },
        
        announceElement(e) {
            if (!this.settings.spellEnabled) return;
            
            const el = e.target.closest('button, a, input, select, label, h1, h2, h3, [role="button"]');
            if (!el) return;

            // Visual feedback ring
            el.style.outline = '4px solid #4f46e5';
            el.style.outlineOffset = '4px';
            el.style.transition = 'outline 0.1s ease';
            
            // Smart Narration Logic
            let text = '';
            if (el.tagName === 'INPUT' || el.tagName === 'SELECT') {
                const label = el.id ? document.querySelector(`label[for="${el.id}"]`) : null;
                text = (label ? 'Campo: ' + label.innerText : '') + ' ' + (el.placeholder ? ' Sugerencia: ' + el.placeholder : '') + (el.value ? ' Valor actual: ' + el.value : '');
            } else {
                text = el.getAttribute('aria-label') || el.innerText || el.placeholder || el.title || el.alt;
            }
            
            if (text && text.trim()) {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(text.trim());
                utterance.lang = 'es-ES';
                utterance.onend = () => {
                    el.style.outline = 'none';
                };
                window.speechSynthesis.speak(utterance);
            } else {
                setTimeout(() => el.style.outline = 'none', 500);
            }
        },
        
        trackGuide(e) {
            if (this.settings.readingGuide) {
                this.guideY = e.clientY;
            }
        }
    }));
});
