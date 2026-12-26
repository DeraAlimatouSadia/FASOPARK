<?php
/*
   Fichier de configuration de FASOPARK.
*/

// Connexion à la base de données (valeurs par défaut de WampServer)
$mysql_host  = 'localhost';
$mysql_login = 'root';
$mysql_pass  = '';
$mysql_db    = 'fasopark';
$mysql_port  = 3306;   // MariaDB utilise 3307 si MySQL est aussi activé dans WampServer

// true : affiche le détail des erreurs. Mettre false en exploitation.
define('MODE_DEBUG', true);

define('FUSEAU_HORAIRE', 'Africa/Ouagadougou');

// Durée de conservation de l'historique (cahier des charges, données personnelles)
define('CONSERVATION_MOIS', 12);

// Nombre de sauvegardes quotidiennes gardées dans le dossier sauvegardes 
//30 pour un mois
define('SAUVEGARDES_GARDEES', 30);

// Un lieu est signalé « presque plein » à partir de ce pourcentage
define('SEUIL_SATURATION', 90);

// Taille maximale d'une photo de carte grise, en octets (8 Mo)
define('PHOTO_TAILLE_MAX', 8388608);
?>
