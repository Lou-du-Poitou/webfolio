<?php

/**
 * Renvoie une icône (FontAwesome)
 * (Paramètres protégés des XSS)
 * @param string $iconType
 * @param string $iconName
 * @return string (HTMLSpanElement)
 */
function iconElement(
    string $iconType,
    string $iconName
) {
    $typeHTML = htmlspecialchars($iconType);
    $nameHTML = htmlspecialchars($iconName);

    $html = <<<HTML
    <span class="fa-$typeHTML fa-$nameHTML"
        aria-hidden="true"
    ></span>
HTML;

    return $html;
}