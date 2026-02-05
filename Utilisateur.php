<?php

class Utilisateur
{
public $login;
public $mdp;
public $timestamp;
public function __construct($login, $mdp){
    $this->login = $login;
    $this->mdp = md5($mdp);
    $this->timestamp = time();
}

    public function getLogin()
    {
        return $this->login;
    }

    public function setLogin($login)
    {
        $this->login = $login;
    }

    public function getMdp()
    {
        return $this->mdp;
    }

    public function setMdp($mdp)
    {
        $this->mdp = md5($mdp);
    }

    public function __destruct(){
        echo "<p><b>Supression de $this->login</b></p>";
    }

    public function __toString(){
    return "<p>Login: <b>$this->login</b>
 et MDP: <b>$this->mdp</b>
 et timestamp: <b>$this->timestamp</b></p>";
    }

public function __sleep(){
    return(array('login','mdp','timestamp'));
}

public function __wakeup(){
    echo "<p>C'est l'heure de se réveiller</p>";
}

public function miseEnFormeTime(){
    setlocale(LC_ALL, 'fr_FR.UTF-8');
    $format=date("l m Y à H:i:s",$this->timestamp);
    return(strftime($format,$this->timestamp));
}

public function information(){
    $dateCreation=$this->miseEnFormeTime();
    return("$this->login - $this->mdp - crée le : $dateCreation");
}
}