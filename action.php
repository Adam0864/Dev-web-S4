<?php
require_once("Utilisateur.php");
if (isset($_POST["login"],$_POST["password"])){
    $login=$_POST["login"];
    $mdp=$_POST["password"];
    if (verif2($login,$mdp)){
        session_start();
        $user = new Utilisateur($login,$mdp);
        $_SESSION['user'] = serialize($user);
        header('Location: admin.php');
    }
    else {
        header('Location: formulaire.php?error');
    }
}
else {
    header('Location: formulaire.php?error');
}

function verif($login,$mdp){
    $data = json_decode(file_get_contents("data/data2.json"));
    if ($login == $data->login && md5($mdp) == $data->mdp){
        return true;
    }
    else{
    return false;
    }
}

function verif2($login,$mdp){
    $data = simplexml_load_file("data/data2.xml");
    if ($login == $data->children()[0]->login && md5($mdp) == $data->children()[0]->mdp){
        return true;
    }
    else{
        return false;
    }
}
?>