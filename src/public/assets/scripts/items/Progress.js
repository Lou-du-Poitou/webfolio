import { state } from "../../libs/handlestatejs/handlestate.mjs";

/**
 * Permet de gérer l'item bar de progression
 * @param {HTMLDivElement} $element 
 * @returns {void}
 */
function Progress($element) {
    const progress = state(0);

    addEventListener('scroll', () => {
        const documentElement = document.documentElement;
        
        const scrolled = documentElement.scrollTop;
        const total = documentElement.scrollHeight - documentElement.clientHeight;
        const percentage = Math.round((scrolled / total) * 100);
        progress.set(percentage);
    });

    progress.connect(() => {
        $element.style.width = progress.get() + "%";
    });
}

export default Progress;