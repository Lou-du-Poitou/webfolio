<?php

/**
 * Différents contenus structurés susceptible
 * d'être affichés sur le site
 */

// Navigation
const NAVIGATION = [
    "#parcours" => "Parcours",
    "#experiences" => "Expériences",
    "#projets" => "Projets"
];

// Mon parcours
const PARCOURS = [
/*
    [
        "title" => str,
        "years" => [int, int],
        "text" => [...str],
        "link" => str
    ],
*/
    [
        "title" => "Licence informatique Tours",
        "years" => [2025, 2026],
        "text" => [
            "Actuellement en deuxième année, première année obtenue avec mention."
        ],
        "link" => "https://www.univ-tours.fr/formations/licence-sciences-technologies-sante-mention-informatique-parcours-systemes-logiciels-securite/"
    ],
    [
        "title" => "LP2I Jaunay Marigny",
        "years" => [2022, 2024],
        "text" => [
            "Baccalauréat scientifique obtenu avec les spécialités Mathématiques, Physique-Chimie, Sciences de l'ingénieur et l'option Mathématiques-expertes."
        ],
        "link" => "https://lp2i-poitiers.fr/"
    ]
];

// Mes expériences
const EXPERIENCES = [
/*
    [
        "title" => str,
        "duration" => str,
        "text" => [...str],
        "link" => str,
        "skills" => [...str]
    ],
*/
    [
        "title" => "Créa Campus",
        "duration" => "1 ans",
        "text" => [
            "Inscription au concours étudiant entrepreneur Pépite.",
            "Concrétisation du projet Garoux Social."
        ],
        "link" => "https://www.pepite-centre.fr/",
        "skills" => [
            "Gestion de projet",
            "Management d'équipe",
            "Communication"
        ]
    ],
    [
        "title" => "Stage CNOUS",
        "duration" => "1 mois",
        "text" => [
            "Stage d'un mois au service informatique du CNOUS.",
            "Développement d'un logiciel de caisse version Web.",
            "Utilisation de Git, Docker et Angular avec TypeScript."
        ],
        "link" => "https://www.lescrous.fr/",
        "skills" => [
            "Développement Web",
            "Communication",
            "Autonomie"
        ]
    ],
    [
        "title" => "Escrime",
        "duration" => "6 ans",
        "text" => [
            "Pratique de l'escrime pendant six années dont une au niveau national, avec des compétitions partout en France.",
            "Arbitrage des plus jeunes lors des compétitions dans le département de la Vienne."
        ],
        "link" => "https://www.stadepoitevin-escrime.fr/",
        "skills" => [
            "Esprit d'équipe",
            "Organisation",
            "Persévérance",
            "Gestion du stress",
            "Rigueur"
        ]
    ],
    [
        "title" => "Stage collège",
        "duration" => "1 semaine",
        "text" => [
            "Stage de maître d'armes d'escrime.",
            "Préparation de séances et assistance auprès d'un maître d'armes.",
            "Entraînement sportifs pour jeunes et de santé pour adultes."
        ],
        "link" => "https://phrasesdarmes.fr/",
        "skills" => [
            "Organisation",
            "Pédagogie",
            "Adaptation"
        ]
    ]
];

// Mes projets
const PROJETS = [
/*
    [
        "title" => str,
        "subtitle" => str,
        "text" => [...str],
        "link" => str,
        "tools" => [...str],
        "goals" => [...str]
    ],
*/
    [
        "title" => "Garoux Social",
        "subtitle" => "www.garoux.ovh",
        "text" => [
            "Réseau social français indépendant.",
            "Je dirige ce projet et y développe la partie Web Serveur/Client et base de données.",
            "(En cours de développement)"
        ],
        "link" => "https://www.garoux.ovh/",
        "tools" => [
            "SolidJS",
            "NodeJS",
            "ExpressJS",
            "MariaDB",
            "PHP",
            "Git",
            "CSS"
        ],
        "goals" => [
            "Créer une alternative Française aux réseaux sociaux connus.",
            "Concrétiser un projet."
        ]
    ],
    [
        "title" => "bcodparser",
        "subtitle" => "python package",
        "text" => [
            "Module python permettant de décoder le champ Bluetooth Class of Device (CoD).",
            "+ 1 600 téléchargements"
        ],
        "link" => "https://pypi.org/project/bcodparser",
        "tools" => [
            "Python",
            "Bluetooth"
        ],
        "goals" => [
            "Publier un package python.",
            "Développer un projet utilitaire à partir d'un documentation.",
            "Travailler sur les structures de données : BitField."
        ]
    ],
    [
        "title" => "GrrEvent",
        "subtitle" => "projet L1 informatique",
        "text" => [
            "Application permettant de planifier et de référencer des événements.",
            "Gestion avancé du SEO et de la sécurité du site."
        ],
        "link" => "https://github.com/Lou-du-Poitou/grrevent",
        "tools" => [
            "PHP",
            "MariaDB",
            "CSS",
            "Git"
        ],
        "goals" => [
            "Découvrir le langage de rendu côté serveur PHP.",
            "Travailler sur la sécurité et le SEO d'une application Web."
        ]
    ],
    [
        "title" => "HandleStateJS",
        "subtitle" => "JavaScript library",
        "text" => [
            "Mini librairie JavaScript de rendu Web dynamique Front-End.",
        ],
        "link" => "https://github.com/Lou-du-Poitou/handlestatejs",
        "tools" => [
            "JavaScript"
        ],
        "goals" => [
            "Mieux comprendre le fonctionnement des Frameworks Front-End actuels.",
            "Avoir une librairie réactive réutilisable pour mes projets."
        ]
    ]
];

// Mes réseaux
const RESEAUX = [
/*
    [
        "title" => str,
        "icon" => [str, str],
        "label" => str,
        "link" => str
    ],
*/
    [
        "title" => "Email",
        "icon" => ["solid", "envelope"],
        "label" => "Mon Email",
        "link" => "mailto:contact@loudupoitou.fr"
    ],
    [
        "title" => "LinkedIn",
        "icon" => ["brands", "linkedin"],
        "label" => "Mon LinkedIn",
        "link" => "https://www.linkedin.com/in/lou-chevalier-53737144a/",
    ],
    [
        "title" => "GitHub",
        "icon" => ["brands", "github"],
        "label" => "Mon GitHub",
        "link" => "https://github.com/Lou-du-Poitou",
    ],
    [
        "title" => "Codeberg",
        "icon" => ["brands", "codeberg"],
        "label" => "Mon Codeberg",
        "link" => "https://codeberg.org/lou_du_poitou",
    ]
];