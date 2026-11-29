import { state } from "../../libs/handlestatejs/handlestate.mjs";

/**
 * Permet de gérer une carte retournable
 * @param {HTMLDivElement} $element
 * @returns {void} 
 */
function FlipCard($element) {
    const IS_FLIPPED_CLASS = 'is-flipped';
    const FOCUSABLES = ['A', 'BUTTON', 'INPUT', 'SELECT'];

    const flipped = state(false);

    /** @var {HTMLDivElement} $front */
    const $front = $element.querySelector('[data-face="front"]');
    
    /** @var {HTMLDivElement} $back */
    const $back = $element.querySelector('[data-face="back"]');

    $element.addEventListener('click', (e) => {
        if (FOCUSABLES.includes(e.target.tagName)) {
            return;
        }

        flipped.set(v => !v);
    });

    $element.addEventListener('keyup', (e) => {
        if (e.key === 'Enter') {
            flipped.set(v => !v);
        }
    });

    flipped.connect(() => {
        if (flipped.get()) {
            $element.classList.add(IS_FLIPPED_CLASS);

            $back.removeAttribute('aria-hidden');
            $back.removeAttribute('inert');

            $front.setAttribute('aria-hidden', 'true');
            $front.setAttribute('inert', '');
        } else {
            $element.classList.remove(IS_FLIPPED_CLASS);

            $front.removeAttribute('aria-hidden');
            $front.removeAttribute('inert');

            $back.setAttribute('aria-hidden', 'true');
            $back.setAttribute('inert', '');
        }
    });
}

export default FlipCard;