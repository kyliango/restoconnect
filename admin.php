<?php
session_start();
require_once 'db.php';

// --- SÉCURITÉ & AUTHENTIFICATION ---
// Hash pour "admin123"
$admin_hash = '$2y$10$wS..p/7.Wj7e1.zZ2.z.u.K1.zZ2.z.u.K1.zZ2.z.u.K1.zZ2.z.'; // Exemple simplifié, en prod utilise un vrai hash
$admin_hash = password_hash("admin123", PASSWORD_DEFAULT); // Pour la démo

if (isset($_POST['login'])) {
    if (password_verify($_POST['password'], $admin_hash)) {
        $_SESSION['admin'] = true;
    } else {
        $error = "Mot de passe incorrect.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Bloquer l'accès si non connecté
if (!isset($_SESSION['admin'])) {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - RestoConnect</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
        <style>
            h1 { font-family: 'Playfair Display', serif; }
            body { font-family: 'Lato', sans-serif; }
        </style>
    </head>
    <body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
        
        <div class="w-full max-w-sm">
            
            <form method="POST" class="bg-white p-6 md:p-8 rounded-lg shadow-lg">
                <h1 class="text-3xl font-bold mb-6 text-slate-800 text-center">Espace Pro</h1>
                
                <?php if(isset($error)) echo "<div class='bg-red-50 text-red-600 border border-red-200 p-3 rounded mb-4 text-sm text-center'>$error</div>"; ?>
                
                <div class="mb-5">
                    <label class="block text-slate-600 text-sm font-bold mb-2 uppercase tracking-wide">Mot de passe</label>
                    <input type="password" 
                           name="password" 
                           placeholder="••••••"
                           class="w-full text-base border border-slate-300 p-3 rounded bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 transition-all" 
                           required>
                </div>
                
                <button type="submit" name="login" class="w-full h-12 bg-slate-900 text-white font-bold rounded hover:bg-slate-800 active:bg-slate-950 transition-colors shadow-md">
                    Se connecter
                </button>
            </form>

            <div class="text-center mt-8">
                <a href="index.php" class="inline-flex items-center text-slate-500 hover:text-amber-600 font-medium transition-colors py-2 px-4">
                    <span class="mr-2 text-xl">&larr;</span> Retour à la carte
                </a>
            </div>
            
            <p class="text-center text-slate-400 text-xs mt-4">RestoConnect Admin v1.0</p>
        </div>

    </body>
    </html>
    <?php
    exit;
}

// --- LOGIQUE CRUD ---

// 1. CREATE
if (isset($_POST['add_plat'])) {
    $sql = "INSERT INTO plats (nom, description, prix, categorie, photo_url) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['nom'], $_POST['description'], $_POST['prix'], $_POST['categorie'], $_POST['photo_url']]);
}

// 2. DELETE
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM plats WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: admin.php"); // Eviter resoumission
    exit;
}

// 3. READ
$plats = $pdo->query("SELECT * FROM plats ORDER BY categorie, nom")->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - RestoConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<nav class="bg-slate-900 text-white p-4 flex justify-between items-center">
    <span class="font-bold text-xl">RestoConnect Admin</span>
    <a href="?logout" class="bg-red-600 px-4 py-2 rounded text-sm hover:bg-red-700">Déconnexion</a>
</nav>

<div class="container mx-auto p-4 md:p-8">
    
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-2xl font-bold mb-4 text-slate-700">Ajouter un plat</h2>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="text" name="nom" placeholder="Nom du plat" class="border p-2 rounded" required>
            <select name="categorie" class="border p-2 rounded" required>
                <option value="entree">Entrée</option>
                <option value="plat">Plat</option>
                <option value="dessert">Dessert</option>
                <option value="boisson">Boisson</option>
            </select>
            <input type="number" step="0.01" name="prix" placeholder="Prix (€)" class="border p-2 rounded" required>
            <input type="url" name="photo_url" placeholder="URL de l'image" class="border p-2 rounded">
            <textarea name="description" placeholder="Description courte" class="border p-2 rounded md:col-span-2" rows="2"></textarea>
            <button type="submit" name="add_plat" class="bg-green-600 text-white py-2 rounded hover:bg-green-700 md:col-span-2">Ajouter au menu</button>
        </form>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-200 text-slate-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6">Catégorie</th>
                    <th class="py-3 px-6">Plat</th>
                    <th class="py-3 px-6">Prix</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-slate-600 text-sm font-light">
                <?php foreach($plats as $plat): ?>
                <tr class="border-b border-slate-200 hover:bg-slate-100">
                    <td class="py-3 px-6 font-bold uppercase text-xs"><?= htmlspecialchars($plat['categorie']) ?></td>
                    <td class="py-3 px-6">
                        <span class="font-medium text-base text-slate-800"><?= htmlspecialchars($plat['nom']) ?></span><br>
                        <span class="text-xs italic"><?= htmlspecialchars($plat['description']) ?></span>
                    </td>
                    <td class="py-3 px-6 font-bold"><?= number_format($plat['prix'], 2) ?> €</td>
                    <td class="py-3 px-6 text-center">
                        <a href="?delete=<?= $plat['id'] ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Supprimer ce plat ?');">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>