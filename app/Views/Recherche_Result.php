<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ISTICHARA - Trouver un professionnel</title>
<link rel="stylesheet" href="/public/assets/style.css">
</head>
<body>

<header>
    <div class="logo"><h1>ISTICHARA</h1></div>
    <nav>
        <a href="#">Accueil</a>
        <a href="#">Recherche</a>
        <a href="#">Contact</a>
        <a href="#">Connexion</a>
    </nav>
</header>

<div class="container">
    <div class="search-bar">
        <input type="text" placeholder="Nom du professionnel">
        <select>
            <option value="">Ville</option>
            <option value="casablanca">Casablanca</option>
            <option value="rabat">Rabat</option>
        </select>
        <select>
            <option value="">Type</option>
            <option value="lawyer">Avocat</option>
            <option value="bailiff">Huissier</option>
        </select>
        <button>Rechercher</button>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Me. Ahmed Benali</h3>
            <p>Type: Avocat</p>
            <p>Ville: Casablanca</p>
            <p>Tarif horaire: 500 MAD</p>
            <p>Expérience: 10 ans</p>
            <button>Voir Profil</button>
        </div>
        <div class="card">
            <h3>Me. Samira El Fassi</h3>
            <p>Type: Huissier</p>
            <p>Ville: Rabat</p>
            <p>Tarif horaire: 350 MAD</p>
            <p>Expérience: 7 ans</p>
            <button>Voir Profil</button>
        </div>
        <!-- Ajouter d'autres cards dynamiquement -->
    </div>
</div>

<footer>
    &copy; 2026 ISTICHARA | Tous droits réservés
</footer>

</body>
</html>
