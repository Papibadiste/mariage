 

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

        $text = '<div class="card">
        <h1>Le Grand "Qui est-ce ?"</h1>
    
    <div>Saurez-vous retrouver les invités qui se cachent derrière ces descriptions ? <br>
    Parcourez la salle, discutez, menez l\'enquête et prenez vous en photo avec la personne correspondante  !</div>
    
        <div class="grid-container">
            <div class="grid-item">
                Taille: </br>
                '.$taile.'
            </div>
            <div class="grid-item">
                Jeu de société préféré: </br>
                '.$jds.'
            </div>
            <div class="grid-item">
                Destination de rêve: </br>
                '.$pays.'
            </div>
            <div class="grid-item">
                Métier: </br>
                '.$metier.'
            </div>
            <div class="grid-item">
                <img style="width: 100px;"
                    src="1.png"
                    alt="Tranche de pamplemousse sur une pile d\'autres tranches" />
            </div>
            <div class="grid-item">
                Statut: </br>
                '.$status.'
            </div>
            <div class="grid-item">
                Chanteur/Chanteuse préféré: </br>
                '.$chanteur.'
            </div>
            <div class="grid-item">
                Signe Astrologique: </br>
                '.$signe.'
            </div>
            <div class="grid-item">
                Sport favori: </br>
                '.$sport.'
            </div>
        </div>
        <div style="padding-bottom: 15px;">
        ✨ Amusez-vous bien et que le meilleur enquêteur gagne ! ✨ </br>
        Joueur N°'.$i.'
        </div>
    </div>' ;

        // Exemple d'affichage des données
        if($i !== 0){
        echo $text;
        }

        $i++;
    }
    }

    ?>
    </div>

</body>
</html>