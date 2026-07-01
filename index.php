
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

// 2 - afficher touts les categories qui non pas de produits!

// for($i = 0; $i < count($categories); $i++) {
//     if(empty($categories[$i]['produits'])) {
//         echo $i."\n";
//     }
// }

 foreach($categories as $index) {
    if(empty($index['produits'])) {
        echo $index['nom']."\n";
    }
 }

// 3 - création de nouvelle catégorie!

// controle saisir du code!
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

// controle de siasir du nom!
$validNom = true;
do {
    $nom = readline("Entre Votre Nom: ");
    if(empty($nom)) {
        echo "Le nom est obligatoire!";
        $validNom = false;
    } else {
        foreach($categories as $index) {
            if($index['nom'] == $nom) {
                echo "Erreur Ce nom exist dejas!";
                $validNom = false;
                break;
            }
        }
    }
} while (!$validNom);

$categorie = [
    'nom' => $nom,
    'code' => $code,
    'produits' => []
];

$categories[] = $categorie;

// 4 -  jouter un prooduit a un categorie!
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


// 5 - Ajouter un categorie en luis affectant des produits tant que utlisateur confirme action!
  $codeIsValid = true;
    
do { 
        
    $code = readline("saisir le code :");
    if (empty($code)) {
           echo "le code est obligatoire \n";
            $codeIsValid = false;
    }else{
        foreach ($categories as  $categorie ) {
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
             $nomIsValid= false;
        }else{
            foreach ($categories as  $categorie ) {
               if (($categorie["nom"]) === $nom) {
                $nomIsValid = false;
                echo "le nom existe deja ..."; 
         }
       }  
}
    } while (!$nomIsValid);

     $produits = [];
     do {
         $produit =   [
                    "nom" => readline("saisir le nom : "),
                    "reference" => readline("saisir la reference : "),
                    "prix" => (int)readline("saisir le prix : "),
                    "quantite" => (int)readline("saisir la quantité : ")
                  ];
          $produits[]= $produit;

          $choix = strtolower(readline(" voulez vous continuer  oui/non "));
          
     } while ($choix === "oui");

    $categorie  =   [
            "code" => $code,
            "nom" => $nom,
            "produits" =>  $produits 
         ];

         $categories[] = $categorie;


?>