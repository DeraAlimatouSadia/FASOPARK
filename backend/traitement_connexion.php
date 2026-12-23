<?php
include_once('connexion_base.php');

$login = $_POST['login'];
$mdp   = $_POST['mot_de_passe'];

$sql = "SELECT * FROM utilisateur WHERE LOGIN = '$login'";
$resultat = mysqli_query($connexion, $sql);
$ligne = mysqli_fetch_assoc($resultat);

if ($ligne && password_verify($mdp, $ligne['MOT_DE_PASSE']) && $ligne['STATUT_UTILISATEUR'] == 1)  {
    echo "Connexion réussie.";
} else {
    echo "Login ou mot de passe incorrect.";
}
?>
