import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['toggle', 'menu'];

    connect() {
        this.isOpen = false;
    }

    toggle() {
        this.isOpen = !this.isOpen;
        this.sync();
    }

    close() {
        if (!this.isOpen) {
            return;
        }
        this.isOpen = false;
        this.sync();
    }

    sync() {
        this.menuTarget.hidden = !this.isOpen;
        this.menuTarget.classList.toggle('is-open', this.isOpen);
        this.menuTarget.setAttribute('aria-hidden', this.isOpen ? 'false' : 'true');
        this.toggleTarget.classList.toggle('is-open', this.isOpen);
        this.toggleTarget.setAttribute('aria-expanded', this.isOpen ? 'true' : 'false');
        document.body.style.overflow = this.isOpen ? 'hidden' : '';
    }
}
