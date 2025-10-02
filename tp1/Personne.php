<?php

class Personne
{
    public $nom;
    public $prenom;
    public $dateNaissance;
    public $mail;

    /**
     * @param $propriete
     */
    public function __construct(string $nom,string $prenom, DateTime $dateNaissance,$mail)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->mail =  $mail;
    }

    public function __toString()
    {
        return $this->nom . $this->prenom . $this->dateNaissance . $this->mail;
    }
    public function sePresenter(){
        echo 'Je suis ' + $this->__toString();
    }

}