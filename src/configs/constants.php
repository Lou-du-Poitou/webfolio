<?php

/**
 * Renvoie les initiales d'un nom complet
 * @param string $fullName
 * @return string $initials
 */
$GET_INITIALS = function(string $fullName) {
    $initials = "";

    $names = explode(" ", $fullName);
    foreach ($names as $name) {
        if (!empty($name)) {
            $initials .= strtoupper($name[0]);
        }
    }

    return $initials;
};

// À propos du WebFolio
define('SELF_AUTHOR', 'Lou Chevalier');
define('SELF_PSEUDO', 'Lou du Poitou');
define('SELF_INITIALS', $GET_INITIALS(SELF_AUTHOR));
define('SELF_TYPE', 'WebFolio');
define('SELF_TITLE', SELF_AUTHOR);
define('SELF_URL', 'https://loudupoitou.fr');
define('SELF_EMAIL', 'contact@loudupoitou.fr');
define('SELF_SOURCE', 'https://github.com/Lou-du-Poitou/webfolio');