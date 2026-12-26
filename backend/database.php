<?php
/* Fonctions d'accès à la base de données, avec mysqli. */

/* Ouvre une connexion. Avec une base vide (''), on se connecte au serveur seul (installation). */
function connexion_serveur(string $base)
{
    global $mysql_host, $mysql_login, $mysql_pass, $mysql_port;

    // Une erreur SQL déclenche une exception, que l'on traite avec try / catch.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $connexion = mysqli_connect($mysql_host, $mysql_login, $mysql_pass, $base, $mysql_port);
    mysqli_set_charset($connexion, 'utf8mb4');

    // Mode strict : une valeur trop longue ou incorrecte est refusée, jamais coupée.
    $fuseau = date('P');
    mysqli_query($connexion, "SET time_zone = '$fuseau', sql_mode = 'STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION'");
    return $connexion;
}

/* Prépare une valeur pour l'écrire dans une requête SQL, sans risque d'injection SQL. */
function valeur_sql($connexion, $valeur)
{
    if (is_null($valeur)) {
        return 'NULL';
    }
    if (is_int($valeur)) {
        return (string) $valeur;
    }
    return "'" . mysqli_real_escape_string($connexion, (string) $valeur) . "'";
}

/*
   Envoie une requête à la base et renvoie le résultat.
   Chaque « ? » est remplacé par une valeur du tableau, dans l'ordre et protégée.
   Exemple : requete('SELECT * FROM lieu WHERE id_lieu = ?', array(5));
*/
function requete(string $sql, array $valeurs = array())
{
    global $link;

    $morceaux = explode('?', $sql);
    if (count($morceaux) - 1 != count($valeurs)) {
        throw new Exception('Nombre de valeurs incorrect pour la requête : ' . $sql);
    }
    $sql_complet = $morceaux[0];
    for ($i = 0; $i < count($valeurs); $i++) {
        $sql_complet = $sql_complet . valeur_sql($link, $valeurs[$i]) . $morceaux[$i + 1];
    }

    try {
        return mysqli_query($link, $sql_complet);
    } catch (mysqli_sql_exception $e) {
        $texte = message_regle($e);
        if ($texte == '') {
            throw $e;                      // erreur inconnue : traitée par page_erreur()
        }
        throw new ErreurMetier($texte);    // règle de la base : message pour l'utilisateur
    }
}

/* Message à montrer quand une règle de la base (trigger ou CHECK) refuse l'opération, sinon ''. */
function message_regle($e): string
{
    switch ($e->getCode()) {
        case 1644:   // trigger : le message est déjà en français
            return $e->getMessage();
        case 3819:   // CHECK sur MySQL
        case 4025:   // CHECK sur MariaDB
            if (preg_match('/ck_(passage_dates|vacation_heures)/', $e->getMessage())) {
                return "Refusé : cette heure est avant l'heure d'entrée ou d'ouverture. Vérifiez la date et l'heure de l'ordinateur.";
            }
            return 'Opération refusée par une règle de la base. Vérifiez la saisie ou prévenez le gérant.';
        default:
            return '';
    }
}

/* Première ligne du résultat, sous forme de tableau associatif, ou null. */
function ligne(string $sql, array $valeurs = array())
{
    $resultat = requete($sql, $valeurs);
    return mysqli_fetch_assoc($resultat);
}

/* Toutes les lignes du résultat, dans un tableau. */
function lignes(string $sql, array $valeurs = array()): array
{
    $resultat = requete($sql, $valeurs);
    $tableau = array();
    while ($enregistrement = mysqli_fetch_assoc($resultat)) {
        $tableau[] = $enregistrement;
    }
    return $tableau;
}

/* Première colonne de la première ligne, ou null. */
function valeur(string $sql, array $valeurs = array())
{
    $resultat = requete($sql, $valeurs);
    $enregistrement = mysqli_fetch_row($resultat);
    if (is_null($enregistrement)) {
        return null;
    }
    return $enregistrement[0];
}

/* Transactions (InnoDB) : toutes les requêtes réussissent, ou aucune n'est gardée. */
function demarrer_transaction()
{
    global $link;
    mysqli_query($link, 'START TRANSACTION');
}

function valider_transaction()
{
    global $link;
    mysqli_query($link, 'COMMIT');
}

function annuler_transaction()
{
    global $link;
    mysqli_query($link, 'ROLLBACK');
}
?>
