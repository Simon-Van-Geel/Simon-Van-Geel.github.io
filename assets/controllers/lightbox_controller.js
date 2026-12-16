import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal', 'image', 'caption'];

    connect() {
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            this.boundBackdropClick = (event) => {
                if (event.target !== this.modalTarget) {
                    return;
                }
                const rect = this.modalTarget.getBoundingClientRect();
                const isOutside =
                    event.clientX < rect.left ||
                    event.clientX > rect.right ||
                    event.clientY < rect.top ||
                    event.clientY > rect.bottom;
                if (isOutside) {
                    this.modalTarget.close();
                }
            };
            this.modalTarget.addEventListener('click', this.boundBackdropClick);
        }
    }

    disconnect() {
        if (this.boundBackdropClick && this.hasModalTarget) {
            this.modalTarget.removeEventListener('click', this.boundBackdropClick);
        }
    }

    open(event) {
        const { src, caption, alt } = event.params;
        this.imageTarget.src = src;
        this.imageTarget.alt = alt || caption || '';
        this.captionTarget.textContent = caption || '';

        if (!this.modalTarget.open) {
            this.modalTarget.showModal();
        }
    }

    close() {
        if (this.modalTarget.open) {
            this.modalTarget.close();
        }
    }

    onClose() {
        this.imageTarget.removeAttribute('src');
        this.imageTarget.alt = '';
        this.captionTarget.textContent = '';
    }
}
