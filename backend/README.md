# Back-end de FASOPARK (en cours)

La partie de l'application qui travaille avec la base de données.

## Nos fichiers

1. `connexion_base.php` : se connecte à la base de données
2. `creation_admin.php` : crée le premier administrateur
3. `traitement_connexion.php` : vérifie le login et le mot de passe
4. categorie_lieu.php : pour L'initialisation de la base **(Ce fichier sert à pré-remplir la base de données au démarrage de l'application avec les catégories principales et courantes (Hôpital, Université, Gare routière, Stade). Cela évite à l'utilisateur de devoir tout saisir à la main la première fois et garantit que les listes déroulantes du site contiennent déjà des choix prêts à l'emploi.")**
5.  ajout_categorie_lieu.php` : ajoute une catégorie de lieu **(rend l'application évolutive et dynamique. Si demain de nouveaux categorie  de lieux apparaissent pas besoin d'ouvrir le code source , il pourra simplement passer par le formulaire pour enrichir la même table )**
6. `type_engin.php` : ajoute un type d'engin (ex : Moto)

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

### ajout_Catégorie de lieu : `test_categorie_lieu.html`

~~~html
<form method="post" action="ajouter_categorie_lieu.php">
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
