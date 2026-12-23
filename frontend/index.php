<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FASOPARK - Connexion</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700&family=Barlow+Condensed:wght@700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="ecran">
        <header class="haut">
            <div class="ticket">
                <h1>FASOPARK</h1>
                <p>Gestion de parking</p>
            </div>
        </header>

        <section class="carte">
            <h2>Connexion</h2>

            <form method="post" action="../backend/traitement_connexion.php">
                <label for="login">Identifiant</label>
                <input type="text" id="login" name="login" required>

                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>

                <button type="submit">Se connecter</button>
            </form>

            <p class="aide">Mot de passe oublié ? Demandez au gérant.</p>
        </section>
    </main>
</body>
</html>
