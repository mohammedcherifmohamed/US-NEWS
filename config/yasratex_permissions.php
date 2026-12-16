<?php

return [
    'roles' => [
        'Admin' => 'Accès complet à toute la plateforme, supervision des commerciaux, gestion des utilisateurs, rôles et permissions.',
        'Commerciale' => 'Gestion de ses propres clients, rédaction de ses rapports terrain, RDV, proformas et factures.',
    ],

    'permissions' => [
        'view dashboard' => 'Accéder au tableau de bord et aux statistiques.',
        'manage clients' => 'Voir, créer et modifier ses fiches clients et leurs rappels.',
        'deactivate clients' => 'Désactiver ou réactiver un client.',
        'manage employees' => 'Consulter la liste des commerciaux et leur activité.',
        'view reports' => 'Consulter les rapports terrain et exporter en PDF.',
        'create reports' => 'Créer, enregistrer en brouillon et soumettre des rapports terrain avec RDV, proformas et factures.',
        'validate reports' => 'Valider, verrouiller ou demander une correction sur un rapport terrain.',
        'manage users' => 'Gérer les comptes utilisateurs, les rôles et les permissions.',
    ],
];
