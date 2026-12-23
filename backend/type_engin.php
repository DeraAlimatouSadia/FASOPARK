<?php
include_once('connexion_base.php');

$libelle =  $_POST['libelle'];

$sql = "INSERT INTO type_engin (LIBELLE) 

VALUES ('$libelle')";

mysqli_query($connexion, $sql);

echo "Type d'engin ajouté.";
?>
