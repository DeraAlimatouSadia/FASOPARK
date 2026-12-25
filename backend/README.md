# Back-end de FASOPARK(En cour)
 la partie que l'utilisateur ne voit pas :
elle parle avec la base de données. Suivez les fichiers dans cet ordre.
**voici de la manière dont j'ai structurer mes fichier**
**FASOPARK/
├── backend/
│----
├── frontend/
│ ---
│   └── css/
        style.css**

## 1. connexion_base.php
Il relie l'application à la base `fasopark`.
Les autres fichiers l'appellent avec `include_once`,
pour écrire la connexion une seule fois.

## 2. creation_admin.php
Il crée le premier administrateur, sinon personne ne peut se connecter.
Le mot de passe est haché avec `password_hash`.
À lancer une seule fois.

## 3. traitement_connexion.php
Il reçoit ce qui est tapé dans le formulaire, puis :
1. cherche l'identifiant dans la table `utilisateur` ;
2. vérifie le mot de passe avec `password_verify` ;
3. vérifie que le compte est actif ;
4. envoie vers la bonne page selon le rôle (admi ou parkeur).

