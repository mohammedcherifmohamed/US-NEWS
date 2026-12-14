<?php

return [
    'roles' => [
        'Admin' => 'Accès complet à toute la plateforme, gestion des utilisateurs, des rôles et des permissions.',
        'Commerciale' => 'Gestion des hôtels, produits, livraisons, validation des rapports terrain et factures.',
        'Livreur' => 'Consultation de ses propres livraisons, mise à jour des statuts/preuves et rédaction de rapports terrain.',
    ],

    'permissions' => [
        'view dashboard' => 'Accéder au tableau de bord, aux statistiques globales et aux suggestions de réapprovisionnement.',
        'manage hotels' => 'Voir, créer et modifier les fiches hôtels, leurs achats et leurs rappels de relance.',
        'deactivate hotels' => 'Désactiver ou réactiver un hôtel.',
        'manage products' => 'Voir, créer et modifier les produits du catalogue.',
        'deactivate products' => 'Désactiver ou réactiver un produit.',
        'manage employees' => 'Consulter la liste des livreurs et leur historique de livraisons.',
        'view deliveries' => 'Consulter les livraisons (toutes pour Commerciale/Admin, les siennes pour Livreur).',
        'create deliveries' => 'Créer de nouvelles livraisons.',
        'reschedule deliveries' => 'Replanifier la date ou réassigner le livreur d\'une livraison.',
        'view reports' => 'Consulter les rapports terrain et exporter en PDF.',
        'create reports' => 'Créer, enregistrer en brouillon et soumettre des rapports terrain.',
        'validate reports' => 'Valider, verrouiller ou demander une correction sur un rapport terrain.',
        'manage invoices' => 'Créer, modifier, filtrer et changer le statut des factures.',
        'manage users' => 'Gérer les comptes utilisateurs, les rôles et les permissions.',
    ],
];
