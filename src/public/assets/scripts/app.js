import { state } from "../libs/handlestatejs/handlestate.mjs";

// Les items à gérer
import Progress from "./items/Progress.js";
import Carousel from "./items/Carousel.js";
import FlipCard from "./items/FlipCard.js";

// Gestion du thème
(function Theme() {
    const KEY_STORAGE_THEME = 'theme';
    const LIGHT_THEME = 'light';
    const DARK_THEME = 'dark';

    const theme = state(
        localStorage.getItem(KEY_STORAGE_THEME) ??
        (matchMedia('(prefers-color-scheme: light)').matches
            ? LIGHT_THEME
            : DARK_THEME)
    );

    /** @var {HTMLButtonElement} $toggleTheme */
    const $toggleTheme = document.querySelector('#toggle-theme');
    $toggleTheme.addEventListener('click', () => {
        theme.set(v => 
            v === LIGHT_THEME
                ? DARK_THEME
                : LIGHT_THEME
        );
    });

    theme.connect(() => {
        document.body.dataset.theme = theme.get();
        localStorage.setItem(
            KEY_STORAGE_THEME,
            theme.get()
        );
    });
})();

// Gestion du menu
(function Menu() {
    const IS_OPEN_CLASS = 'is-open';

    const open = state(false);

    /** @var {HTMLElement} $headerNav */
    const $headerNav = document.querySelector('#header-nav');
    $headerNav.querySelectorAll('a')
        .forEach($link => {
            $link.addEventListener('click', () => {
                open.set(false);
            });
        });
    document.addEventListener('keyup', (e) => {
        if (e.code !== 'Tab') return;

        const $focused = $headerNav.querySelector(':focus');
        if ($focused) {
            open.set(true);
        } else {
            open.set(false);
        }
    });

    /** @var {HTMLButtonElement} $toggleMenu */
    const $toggleMenu = document.querySelector('#toggle-menu');
    $toggleMenu.addEventListener('click', () => {
        open.set(v => !v)
    });

    open.connect(() => {
        if (open.get()) {
            $toggleMenu.setAttribute('aria-expanted', 'true');
            $headerNav.classList.add(IS_OPEN_CLASS);
        } else {
            $toggleMenu.setAttribute('aria-expanted', 'false');
            $headerNav.classList.remove(IS_OPEN_CLASS);
        }
    });
})();

// Gestion des items
(function Items() {
    document.querySelectorAll('[data-item]')
        /** @var {HTMLElement} $element */
        .forEach($element => {
            switch ($element.dataset.item) {
                case 'progress':
                    Progress($element);
                    break;
                case 'carousel':
                    Carousel($element);
                    break;
                case 'flipcard':
                    FlipCard($element);
                    break;
                default:
                    // Composant non défini
            }
        });
})();