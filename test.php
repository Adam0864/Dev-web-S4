<?php
require_once("Utilisateur.php");

$login="prof";
$mdp="prof";

$user=new Utilisateur($login,$mdp);

echo "<p>".$user."</p>";
echo "<p>".$user->mdp."</p>";
echo "<p>".$user->miseEnFormeTime()."</p>";
echo "<p>".$user->information()."</p>";

/* Expression Language EL*/
echo "<p>{$user->information()}</p>";

$user->setLogin("admin");
$user->setMdp("admin");
$data = json_encode($user);
$fp=fopen("data/data2.json","w");
fwrite($fp,$data);
fclose($fp);

$data = json_decode(file_get_contents("data/data2.json"));
print_r($data->login);

$xml = simplexml_load_file("data/data2.xml");
print_r($xml->children()[0]->login);