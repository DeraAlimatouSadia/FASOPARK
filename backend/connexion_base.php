 <?php
 $serveur ="localhost";
 $utilisateur ="root";
 $mot_de_passe ="";
 $db_name ="fasopark";

 mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 
 try{
  $connexion = mysqli_connect($serveur,$utilisateur, $mot_de_passe,$db_name);
 } catch (mysqli_sql_exception $error) {
    die("Erreur :" .$error->getMessage());
 }
 ?>
