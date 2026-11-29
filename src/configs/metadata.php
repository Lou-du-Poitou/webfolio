<?php

require_once __DIR__ . '/constants.php';

// Meta du site <meta>
define('META_AUTHOR', SELF_AUTHOR);
define('META_DESCRIPTION', SELF_AUTHOR . ', étudiant en informatique');
define('META_THEME_COLOR', '#15bc0f');
define('META_KEYWORDS', SELF_TYPE . ',étudiant,france,lou_chevalier,lou_du_poitou');
define('META_ROBOTS', 'all');

// Meta SEO (OG:)
define('META_OG_IMAGE', SELF_URL . '/statics/image.webp');
define('META_OG_SITE_NAME', SELF_PSEUDO);
define('META_OG_TITLE', SELF_TITLE);
define('META_OG_DESCRIPTION', META_DESCRIPTION);
define('META_OG_TYPE', 'website');
define('META_OG_KEYWORDS', META_KEYWORDS);
define('META_OG_URL', SELF_URL);