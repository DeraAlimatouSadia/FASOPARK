/*
  Salut l'équipe !
  J'ai créé ce fichier parce que notre table utilisateur était vide */

<?php
include_once('connexion_base.php');

$mdp = password_hash('SIR123', PASSWORD_DEFAULT);

$sql = "INSERT INTO utilisateur
        (NOM,PRENOM, LOGIN, MOT_DE_PASSE, ROLE, STATUT_UTILISATEUR, DATE_CREATION)
        VALUES ('Esta', 'G3', 'admin', '$mdp', 'ADMIN', 1, NOW())";

mysqli_query($connexion, $sql);

echo "Administrateur créé.";

?>
