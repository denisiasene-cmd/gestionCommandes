<?php


$plats = [
    [
        "id" => 1,
        "nom" => "thiep",
        "prix" => 8000,
        "description" => "thiepboudienne",
        "idGerant" => 3
    ],
    [
        "id" => 2,
        "nom" => "mafe",
        "prix" => 5000,
        "description" => "mafe yapp",
        "idGerant" => 1
    ],
    [
        "id" => 3,
        "nom" => "salade",
        "prix" => 6000,
        "description" => "salade poulets",
        "idGerant" => 2
    ]
];

$livreurs = [
    [
        "id" => 1,
        "nom" => "fallou",
        "statut" => "Disponible"
    ],
    [
        "id" => 2,
        "nom" => "ali",
        "statut" => "Occupé"
    ]
];

$commandes = [
    [
        "id" => 1,
        "statut" => "En attente",
        "idClient" => 1,
        "idPlat" => 1,
        "idLivreur" => null
    ],
    [
        "id" => 2,
        "statut" => "Payée",
        "idClient" => 2,
        "idPlat" => 2,
        "idLivreur" => 1
    ]
];

$paiements = [
    [
        "id" => 1,
        "montant" => 16000,
        "idCommande" => 2
    ]
];

