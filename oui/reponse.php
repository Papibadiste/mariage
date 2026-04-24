 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">

    <style>
        :root {
            --card-bg: #F4F1E9;
            --text-color: #1e293b;
        }

        body {
            font-family: "Cookie", cursive;
            font-weight: 400;
            font-style: normal;
        }

        .card{
            background: #D9B9B0;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            width: 430px;
            text-align: center;

        }

        .grid-container {
            gap: 15px;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(3, 120px); /* 3 colonnes */
            grid-template-rows: repeat(3, 120px);    /* 3 lignes */
        }

        .grid-container2 {
            gap: 15px;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 colonnes */
        }

        .grid-item {
            background-color: var(--card-bg);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 300;
            color: var(--text-color);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            text-align: center;
        }

        .title{
            font-size: 40px;
            font-weight: 200 !important;
        }
    </style>
</head>


<body>
    
    <div class="grid-container2" >
   <?php

    

        $nomFichier = 'oui.csv';

        // 1. Vérifier si le fichier existe
        if (!file_exists($nomFichier)) {
            die("Erreur : Le fichier $nomFichier est introuvable.");
        }

    // 2. Ouvrir le fichier en mode lecture ('r')
    if (($handle = fopen($nomFichier, "r")) !== FALSE) {
    $i = 0;
    // 3. Parcourir chaque ligne du fichier
    // fgetcsv(ressource, longueur_max, séparateur)
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        
        // $data est un tableau indexé : $data[0] est la 1ère colonne, etc.
        $nom    = $data[1];
        $taile  = $data[2];
        $jds  = $data[3];
        $pays  = $data[4];
        $metier  = $data[5];
        $chanteur  = $data[6];
        $status  = $data[7];
        $signe  = $data[8];
        $sport  = $data[9];

        $text = '
        <p >
        Joueur N°'.$i.' ---> '.$nom.'
        </p>' ;

        // Exemple d'affichage des données
        echo $text;

        $i++;
    }
    }

    ?>
    </div>

</body>
</html>