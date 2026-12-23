# Back-end de FASOPARK (en cours)

**Cette partie de l'application assure le lien dynamique entre les interfaces utilisateur et la base de données MySQL.**. pour plus d'éclaircisement veuillez parcour ce fichier README.md 

## Nos fichiers

1. `connexion_base.php` : se connecte à la base de données
2. `creation_admin.php` : crée le premier administrateur
3. `traitement_connexion.php` : vérifie le login et le mot de passe
4. categorie_lieu.php : pour L'initialisation de la base **(Ce fichier sert à pré-remplir la base de données au démarrage de l'application avec les catégories principales et courantes (Hôpital, Université, Gare routière, Stade). Cela évite à l'utilisateur de devoir tout saisir à la main la première fois et garantit que les listes déroulantes du site contiennent déjà des choix prêts à l'emploi.")**
5.  ajout_categorie_lieu.php` : ajoute une catégorie de lieu **(rend l'application évolutive et dynamique. Si demain de nouveaux categorie  de lieux apparaissent pas besoin d'ouvrir le code source , il pourra simplement passer par le formulaire pour enrichir la même table )**
6. `type_engin.php` : ajoute un type d'engin (ex : Moto)
7. lieu.php

## pour tester

1. Créez la base `fasopark` et importez le script SQL.
2. Mettez les fichiers dans `C:\wamp64\www\Gestion_parking`.
3. Ouvrez `localhost/Gestion_parking/connexion_base.php` : une page blanche signifie que la connexion marche.
4. Ouvrez `creation_admin.php` **une seule fois** : le message « Administrateur créé. » doit s'afficher.
5. Créez `test_login.html` avec le code ci-dessous, ouvrez-le via `localhost`, puis connectez-vous avec `admin` / `SIR123` (mot de passe de test).
~~~html
<form method="post" action="traitement_connexion.php">
  <input type="text" name="login" placeholder="Login">
  <input type="password" name="mot_de_passe" placeholder="Mot de passe">
  <button type="submit">Se connecter</button>
</form>
~~~
**Pour les ajouts, même procédure que précédemment : ouvrez le formulaire via `localhost`, puis vérifiez dans la base**

## Exemples de formulaires à copier pour continuer le test

### ajout de la Catégorie lieu : `test_categorie_lieu.html`

~~~html
<form method="post" action="ajout_categorie_lieu.php">
  <input type="text" name="libelle" placeholder="Ex : Marché">
  <button type="submit">Ajouter</button>
</form>
~~~

### Type d'engin : `test_type_engin.html`

~~~html
<form method="post" action="type_engin.php">
  <input type="text" name="libelle" placeholder="Ex : Moto">
  <button type="submit">Ajouter</button>
</form>
~~~
### lieu : `form_lieu.php` 
ce formulaire est different parce qu'il a besoin d'interroger la base de donner.dès l'ouverture de la page pour remplir automatiquement la liste des catégories. d'ou le faite qu'il a l'extension php"
~~~<?php
include_once('connexion_base.php');
$resultat = mysqli_query($connexion, "SELECT * FROM categorie_lieu");
?>
<form method="post" action="lieu.php">
  <input type="text" name="nom" placeholder="Ex : Rood Woko" required>
  <input type="text" name="quartier" placeholder="Quartier">
  <select name="categorie">
    <?php
    while ($ligne = mysqli_fetch_assoc($resultat)) {
        echo "<option value='" . $ligne['ID_CATEGORIE_LIEU'] . "'>" . $ligne['LIBELLE'] . "</option>";
    }
    ?>
  </select>
  <button type="submit">Ajouter</button>
~~~</form>



