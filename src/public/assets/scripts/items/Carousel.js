import { state, computed, batch } from "../../libs/handlestatejs/handlestate.mjs";

/**
 * Permet de gérer un carousel
 * @param {HTMLDivElement} $element 
 * @returns {void}
 */
function Carousel($element) {
    const index = state(0);

    /** @var {HTMLDivElement} $inner */
    const $inner = $element.querySelector('[data-inner]');
    
    // Calculs des mesures
    const getItemsWidth = () => $inner?.firstElementChild?.clientWidth ?? 0;
    const getItemsLength = () => $inner?.childElementCount ?? 0;
    const getInnerWidth = () => $inner?.clientWidth ?? 0;
    const getInnerGap = () => parseFloat(getComputedStyle($inner).gap);
    const getItemsVisible = () => Math.floor(
        innerWidth.get() / itemsWidth.get()
    ); // Doit rester à jour

    // Status des mesures
    const itemsWidth = state(getItemsWidth());
    const itemsLength = state(getItemsLength());
    const innerWidth = state(getInnerWidth());
    const innerGap = state(getInnerGap());
    const itemsVisible = state(getItemsVisible());

    // Détection des changements des mesures
    // puis modification des états
    new MutationObserver(() => {
        itemsLength.set(getItemsLength());
    }).observe($inner, { childList: true });

    new ResizeObserver(() => {
        batch(() => {
            itemsWidth.set(getItemsWidth());
            innerWidth.set(getInnerWidth());
            innerGap.set(getInnerGap());
            itemsVisible.set(getItemsVisible());
            index.set(v => getValidIndex(v));
        });
    }).observe($inner);
    
    const translate = computed(() => {
        const distance = Math.round(
            -index.get() * (itemsWidth.get()+innerGap.get())
        );
        return `translateX(${distance}px)`;
    });

    /**
     * Renvoie un index valide pour slide
     * @param {Number} index 
     * @returns {Number}
     */
    function getValidIndex(index) {
        // 0 < index < (itemsLength() - itemsVisible() > 0)

        const max = Math.max(0, itemsLength.get() - itemsVisible.get());
        return Math.min(Math.max(0, index), max);
    }

    /** @var {HTMLButtonElement} $previous */
    const $previous = $element.querySelector('[data-prev]');
    $previous.addEventListener('click', () => {
        index.set(v => getValidIndex(v - 1));
    });

    /** @var {HTMLButtonElement} $next */
    const $next = $element.querySelector('[data-next]');
    $next.addEventListener('click', () => {
        index.set(v => getValidIndex(v + 1));
    });

    $element.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') {
            index.set(v => getValidIndex(v + 1));
        } else if (e.key === 'ArrowLeft') {
            index.set(v => getValidIndex(v - 1));
        }
    });

    // Pour le tactile
    let startX, endX;

    $inner.addEventListener('touchstart', (e) => {
        if (e.touches) {
            if (e.touches.length > 1)
                return;

            startX = e.touches[0].clientX;
        }
    });

    $inner.addEventListener('touchend', (e) => {
        if (e.changedTouches) {
            if (e.changedTouches.length > 1)
                return;

            endX = e.changedTouches[0].clientX;

            // Limiter les slides accidentelles
            if (Math.abs(startX - endX) < 70)
                return;

            if (startX > endX) {
                index.set(v => getValidIndex(v + 1));
            } else if (startX < endX) {
                index.set(v => getValidIndex(v - 1));
            }
        }
    });

    const buttonRender = () => {
        if (index.get() === 0) {
            $previous.setAttribute('disabled', '');
        } else {
            $previous.removeAttribute('disabled');
        }

        // Ici le rendu dépend de :
        // index, itemsLength, itemsVisible
        // (Voir getValidIndex)
        const lastIndex = getValidIndex(itemsLength.get());
        if (index.get() === lastIndex) {
            $next.setAttribute('disabled', '');
        } else {
            $next.removeAttribute('disabled');
        }
    };
    
    buttonRender(); // Premier rendu
    index.connect(buttonRender, {
        firstRender: false
    });
    itemsLength.connect(buttonRender, {
        firstRender: false
    });
    itemsVisible.connect(buttonRender, {
        firstRender: false
    });

    translate.connect(() => {
        $inner.style.transform = translate.get();
    });
}

export default Carousel;