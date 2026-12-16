import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['toggle', 'menu', 'inertArea'];

    connect() {
        this.isOpen = false;
    }

    toggle() {
        this.isOpen = !this.isOpen;
        this.sync();

        if (this.isOpen) {
            const firstLink = this.menuTarget.querySelector('a');
            firstLink?.focus();
        }
    }

    close(event) {
        if (!this.isOpen) {
            return;
        }
        this.isOpen = false;
        this.sync();

        if (event?.type === 'keydown') {
            this.toggleTarget.focus();
        }
    }

    sync() {
        this.menuTarget.hidden = !this.isOpen;
        this.menuTarget.classList.toggle('is-open', this.isOpen);
        this.menuTarget.setAttribute('aria-hidden', this.isOpen ? 'false' : 'true');
        this.toggleTarget.classList.toggle('is-open', this.isOpen);
        this.toggleTarget.setAttribute('aria-expanded', this.isOpen ? 'true' : 'false');
        this.toggleTarget.setAttribute('aria-label', this.isOpen ? 'Fermer le menu' : 'Ouvrir le menu');

        this.inertAreaTargets.forEach((el) => {
            el.inert = this.isOpen;
        });
    }
}
