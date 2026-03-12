<?php


class Personnage {
    ///Attributs
    private $_force = 40 ;
    private $classe = "plombier";
    private $couleurCasquette = "Rouge";
    private $_vie = 100;
    private $_nom ="Unknown";
     }


    //Méthodes
    public function getForce() {
        return $this->_force;
    }

    public function setForce($force) {
        $this->_force = $force;
    }

    public function getCouleurCasquette() {
        return $this->_couleurCasquette;
    }


    public function setCouleurCasquette($couleur) {
        $this->_couleurCasquette = $couleur;
    }

    public function getClasse() {
        return $this->_classe;
    }


    public function getinfo() {
        return "Force: " . $this->getForce() . ", Classe: " . $this->getClasse() .
         ", Couleur de Casquette: " . $this->getCouleurCasquette();
    }

   public function getfrapper(personnage  $personnage) {
        return $personnage->recevoirDegats($this->_force);

    
        }
    

    public function recevoirDegats($force) {
        if($this->_vie <= 0) {
            echo "Le personnage est déjà vaincu.\n";
        } else if($force >= $this->_vie) {
            $this->_vie = 0;
            return;
           
    
            }
        }
        $this->_vie -= $force; // Réduit la vie de 10 points
        echo "Le personnage a reçu $force points de dégâts. Vie restante: " . $this->_vie . "\n";


    }














    $mario = new Personnage("Mario", 70, "Rouge");
    $luigi = new Personnage("Luigi", 40, "Vert");

    echo $mario->getinfo(); // Affiche Force: 70, Classe: plombier, Couleur de Casquette: Rouge
    echo $luigi->getinfo(); // Affiche Force: 40, Classe: plombier, Couleur de Casquette: Vert

    $mario->setForce(10);
    echo $mario->getForce(); // Affiche 10

    $mario->frapper($luigi);

    // Constructeur et méthodes supplémentaires

    public function __construct($nom, $force, $couleur) {
        $this->_nom = $nom;
        $this->setForce($force);
        $this->setCouleurCasquette($couleur);
    }

 ?>

















   
    














?>













