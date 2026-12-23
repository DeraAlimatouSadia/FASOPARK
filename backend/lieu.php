<?php
include_once('connexion_base.php');

$nom       =  $_POST['nom'];
$quartier  =  $_POST['quartier'];
$categorie = (int) $_POST['categorie'];

$sql = "INSERT INTO lieu (ID_CATEGORIE_LIEU, NOM_LIEU, QUARTIER, ACTIF)
        VALUES ($categorie, '$nom', '$quartier', 1)";
mysqli_query($connexion, $sql);

echo "Lieu ajouté.";
?>
