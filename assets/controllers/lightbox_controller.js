import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal', 'image', 'caption'];

    open(event) {
        const { src, caption, alt } = event.params;
        this.imageTarget.src = src;
        this.imageTarget.alt = alt || caption || '';
        this.captionTarget.textContent = caption || '';
        this.modalTarget.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    close() {
        if (this.modalTarget.hidden) {
            return;
        }
        this.modalTarget.hidden = true;
        this.imageTarget.src = '';
        document.body.style.overflow = '';
    }

    closeOnBackdrop(event) {
        if (event.target === this.modalTarget) {
            this.close();
        }
    }
}
