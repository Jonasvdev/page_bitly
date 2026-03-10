<?php

if(isset($GET['q'])){
    // variable $shortcut raccourcie
    $shortcut = htmlspecialchars($_GET['q']);
    $shortcut = $GET['q'];

    // verifier si le raccourci existe dans la base de données
    $bdd = new PDO('mysql:host=localhost;dbname=bd-bitly;charset=utf8', 'root', '');    
    $req = $bdd->prepare("SELECT url FROM links WHERE shortcut = ?");
    $req->execute(array ($shortcut));

    while($result = $req->fetch()){

        if($result['X'] != 1){
            $url = $result['url'];
        }
    }

    // rediriger vers l'url d'origine
    header("Location: ../?success=true&short_url=http://votre-domaine.com/$code");
    exit();
}

if(isset($_POST['url'])){

    // variable $url raccourcie 
    $url = $_POST['url'];
 }
    // verifier si l'url est valide
if(!filter_var($url, FILTER_VALIDATE_URL)){

    // rediriger vers la page d'accueil avec le lien raccourci
    header("Location: ../?success=true&short_url=http://votre-domaine.com/$code");
    exit();
}

// Rediretion  

$req = $bdd->prepare("SELECT * FROM links WHERE shortcut = ?");
$req->execute(array ($shortcut));

    while($result = $req->fetch()){

        if($result['X'] != 1){
            header("Location: " . $result['url']);
            exit();
        }

   // pas un lien valide

   header("Location: ../?error=true&message=Adress url non valide");
    exit();
   echo "L'URL n'est pas valide.";
   
}

$shortcut = crypt($url, rand());

// verifier si l'url existe deja dans la base de données
// si oui, rediriger vers la page d'accueil avec le lien raccourci

$bdd = new PDO('mysql:host=localhost;dbname=bd-bitly;charset=utf8', 'root', '');
$req = $bdd->prepare("SELECT count(*) AS X FROM links WHERE url = ?");

$req->execute(array ($url));

while($result = $req->fetch()){

    if($result['X'] != 0){
       header("Location: ../?error=true&&message=Adress déjà racourcie");

       exit();

        } }

// Envoie de l'url racourcie vers l'utilisateur 

$req = $bdd->prepare("INSERT INTO links (url, shortcut) VALUES (?, ?)");
$req->execute(array ($url, $shortcut));
header("Location: ../?success=true&message=Votre URL a été raccourcie avec succès !&short_url=" . $shortcut);
exit();




?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Racourcisseur d'url express</title>
    <link rel="stylesheet" type="text/css" href="default.css">
    <link rel="icon" type="image/png" href="favicon.png">
</head>

<body>

   // presentation

  <section id="hello">

    // container

            <div class="container">

            <!-- Header -->

            <header id="logo">

                <img src="pictures/logo.png" alt="logo" class="logo" id="logo">
            </header>

            <!-- Proposition de valeur (VP) -->

                <h1> UNE URL LONG ? RACOURCISSEZ-LA AVEC NOUS </h1>

                <h2> Largement meilleur et plus court que les autres </h2>

                    <!-- Creation du formulaire de raccourcissement d'url --> 

                    <form method="post" action="../">
                        <input type="text" name="url" placeholder="Entrez votre URL à raccourcir" required>

                        <input type="submit" value="Raccourcir">
                    </form>

        <!-- Affichage du résultat ou du message d'erreur --> 

                        <?php
                            if(isset($_GET['error']) && isset($_GET['message'])){ ?>

                         <div class="center">
                            <div id="result">
                            <b><?php echo htmlspecialchars($_GET['message']); ?></b>  
                            </div>
                            
                        </div>
                        <?php
                            } elseif(isset($_GET['success']) && isset($_GET['message']) && isset($_GET['short_url'])){ ?>

                                <div class="center">
                                    <div id="result">
                                    <b><?php echo htmlspecialchars($_GET['message']); ?></b> http://localhost/q=<br>
                                    <a href="<?php echo htmlspecialchars($_GET['short_url']); ?>"><?php echo htmlspecialchars($_GET['short_url']); ?></a>
                                    </div>
                                    
                                </div>
                                
                                <?php } 
                         ?>

            </div> 

    </section>  

  <!-- #region des marques qui nous font confiances -->


  <!--Brands section-->

<section id = "brands" >
    <div class="container">
        <h3> Ces marques nous font confiance</h3>

                <img src="pictures/1.png" alt="1" class="picture">
                <img src="pictures/2.png" alt="2" class="picture">
                <img src="pictures/3.png" alt="3" class="picture">
                <img src="pictures/4.png" alt="4" class="picture">
    </div>

</section>


<section id="pied">

    <footer>    

    <img src="pictures/logo2.png" alt="logo" class="logo" id="logo"> <br>

       <p>2026 &copy; Bitly</p>

   
        <a href="#">Contact</a>
        <a href="#">À propos</a>
   
    </footer>
    

</section>


    </body>
</html>