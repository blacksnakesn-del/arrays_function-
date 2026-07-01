
<?php

$categories = [
    0 => [
        'nom' => "Partie A",
        'code' => "SEN01",
        'produits' => [
            0 => ['nom' => "Riz", 'reference' => "Alimentaire", 'prix' => 18000, 'stock' => 50],
            1 => ['nom' => "Lait", 'reference' => "Alimentaire", 'prix' => 8000, 'stock' => 100]
        ],
    ],

    1 => [
        'nom' => "Partie B",
        'code' => "SEN02",
        'produits' => [
            0 => ['nom' => "Petrole", 'reference' => "Gaz", 'prix' => 138000, 'stock' => 500],
            1 => ['nom' => "Butane", 'reference' => "Gaz", 'prix' => 208000, 'stock' => 150]
        ],
    ],

    2 => [
        'nom' => "Partie C",
        'code' => "SEN03",
        'produits' => [],
    ],
];

function afficherCategoriesSansProduits($categories)
{
    foreach ($categories as $index) {
        if (empty($index['produits'])) {
            echo $index['nom'] . "\n";
        }
    }
}

function controleCode($categories)
{
    do {
        $code = trim(readline("Entre Votre Code: "));
        if (empty($code)) {
            echo "Le code est obligatoire. Veuillez le remplir!\n";
            $validCode = false;
        } else {
            $validCode = true;
            foreach ($categories as $categorie) {
                if ($categorie['code'] === $code) {
                    echo "Erreur: ce code est déjà utilisé!\n";
                    $validCode = false;
                    break;
                }
            }
        }
    } while (!$validCode);

    return $code;
}

function controleNom($categories)
{
    $validNom = true;
    do {
        $nom = readline("Entre Votre Nom: ");
        if (empty($nom)) {
            echo "Le nom est obligatoire!";
            $validNom = false;
        } else {
            foreach ($categories as $index) {
                if ($index['nom'] == $nom) {
                    echo "Erreur Ce nom exist dejas!";
                    $validNom = false;
                    break;
                }
            }
        }
    } while (!$validNom);

    return $nom;
}

function ajouterCategorie($categories, $code, $nom)
{
    $categorie = [
        'nom' => $nom,
        'code' => $code,
        'produits' => []
    ];

    $categories[] = $categorie;

    return $categories;
}

function ajouterProduit($categories)
{
    $categorieExiste = false;
    $code = trim(readline("Entre le code: "));
    foreach ($categories as $key => $categorie) {
        if ($categorie['code'] === $code) {
            echo "Ce code existe!\n";
            $categorieExiste = true;
            break;
        }
    }

    if ($categorieExiste) {
        $produit = [
            'nom' => trim(readline("Entre le nom du produit: ")),
            'reference' => trim(readline("Donner la reference: ")),
            'prix' => (int)readline("Le prix: "),
            'stock' => (int)readline("Le stock: ")
        ];

        $categories[$key]['produits'][] = $produit;
    } else {
        echo "Desoler Aucun categorie trouver!\n";
    }

    return $categories;
}

function ajouterCategorieAvecProduits($categories)
{
    $codeIsValid = true;

    do {
        $code = readline("saisir le code :");
        if (empty($code)) {
            echo "le code est obligatoire \n";
            $codeIsValid = false;
        } else {
            foreach ($categories as $categorie) {
                if (($categorie["code"]) === $code) {
                    $codeIsValid = false;
                    echo "le code existe deja ...\n";
                }
            }
        }
    } while (!$codeIsValid);

    $nomIsValid = true;
    do {
        $nom = readline("saisir le nom : ");
        if (empty($nom)) {
            echo "le nom est obligatoire";
            $nomIsValid = false;
        } else {
            foreach ($categories as $categorie) {
                if (($categorie["nom"]) === $nom) {
                    $nomIsValid = false;
                    echo "le nom existe deja ...";
                }
            }
        }
    } while (!$nomIsValid);

    $produits = [];
    do {
        $produit = [
            "nom" => readline("saisir le nom : "),
            "reference" => readline("saisir la reference : "),
            "prix" => (int)readline("saisir le prix : "),
            "quantite" => (int)readline("saisir la quantité : ")
        ];
        $produits[] = $produit;

        $choix = strtolower(readline(" voulez vous continuer  oui/non "));
    } while ($choix === "oui");

    $categorie = [
        "code" => $code,
        "nom" => $nom,
        "produits" => $produits
    ];

    $categories[] = $categorie;

    return $categories;
}

afficherCategoriesSansProduits($categories);

$code = controleCode($categories);
$nom = controleNom($categories);

$categories = ajouterCategorie($categories, $code, $nom);

$categories = ajouterProduit($categories);

$categories = ajouterCategorieAvecProduits($categories);

?>