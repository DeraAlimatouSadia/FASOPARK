<?php
include_once('connexion_base.php');

$libelle = $_POST['libelle'];

$sql = "INSERT INTO categorie_lieu (LIBELLE) 

            VALUES ('$libelle')";

mysqli_query($connexion, $sql);

echo "Catégorie ajoutée.";
?>
