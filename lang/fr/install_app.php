<?php

declare(strict_types=1);

return [
    'button' => 'Installer l’app',
    'guide' => [
        'title' => 'Ajouter FirstPost à l’écran d’accueil',
        'description' => 'Pour ouvrir FirstPost comme une app sur votre iPhone ou iPad, ajoutez-le à l’écran d’accueil :',
        'steps' => [
            'share' => 'Touchez Partager dans le navigateur.',
            'add' => 'Choisissez Sur l’écran d’accueil.',
            'confirm' => 'Touchez Ajouter.',
        ],
        'safari' => 'Pas de bouton Partager ? Ouvrez cette page dans Safari.',
    ],
    'android_guide' => [
        'title' => 'Ouvrez FirstPost dans Chrome pour l’installer',
        'description' => 'Ce navigateur ne peut pas installer d’apps. Pour installer FirstPost sur votre téléphone :',
        'steps' => [
            'menu' => 'Touchez le menu (⋮) en haut de l’écran.',
            'chrome' => 'Choisissez Ouvrir dans Chrome ou Ouvrir dans le navigateur.',
            'install' => 'Dans Chrome, touchez Installer l’app.',
        ],
        'installed' => 'Déjà installée ? Ouvrez FirstPost depuis l’écran d’accueil.',
    ],
];
