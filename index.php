<?php
require_once 'db.php';

// Récupérer les plats et les trier par catégorie
$stmt = $pdo->query("SELECT * FROM plats ORDER BY FIELD(categorie, 'entree', 'plat', 'dessert', 'boisson')");
$plats = $stmt->fetchAll();

// Organiser par catégorie pour l'affichage
$menu = [];
foreach ($plats as $plat) {
    $menu[$plat['categorie']][] = $plat;
}

// Traduction des catégories pour l'affichage
$cat_names = [
    'entree' => 'Pour Commencer',
    'plat' => 'Les Plats de Résistance',
    'dessert' => 'Douceurs Sucrées',
    'boisson' => 'Boissons'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RestoConnect - Bistrot Moderne</title>
    <meta name="description" content="Découvrez notre carte de saison. Cuisine authentique et moderne.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
        body { font-family: 'Lato', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <header class="bg-slate-900 text-white py-12 px-4 shadow-lg">
        <div class="container mx-auto text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-amber-500 mb-2">RestoConnect</h1>
            <p class="text-slate-300 text-lg italic">Cuisine de marché & Saveurs d'antan</p>
        </div>
    </header>

    <main class="container mx-auto p-4 md:p-8 max-w-4xl" role="main">
        
        <?php foreach ($cat_names as $cat_key => $cat_title): ?>
            <?php if (!empty($menu[$cat_key])): ?>
                
                <section class="mb-12" aria-labelledby="cat-<?= $cat_key ?>">
                    <div class="flex items-center mb-6">
                        <div class="flex-grow h-px bg-slate-300"></div>
                        <h2 id="cat-<?= $cat_key ?>" class="mx-4 text-3xl font-bold text-slate-800 text-center uppercase tracking-widest">
                            <?= $cat_title ?>
                        </h2>
                        <div class="flex-grow h-px bg-slate-300"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php foreach ($menu[$cat_key] as $plat): ?>
                            <article class="flex flex-col md:flex-row bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition-shadow duration-300 group">
                                <div class="w-full md:w-1/3 h-48 md:h-auto overflow-hidden">
                                    <img src="<?= htmlspecialchars($plat['photo_url']) ?>" 
                                         alt="<?= htmlspecialchars($plat['nom']) ?>" 
                                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                </div>
                                
                                <div class="w-full md:w-2/3 p-4 flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-baseline border-b border-amber-200 pb-2 mb-2">
                                            <h3 class="text-xl font-bold text-slate-800"><?= htmlspecialchars($plat['nom']) ?></h3>
                                            <span class="text-lg font-bold text-amber-600 ml-2"><?= number_format($plat['prix'], 2) ?>€</span>
                                        </div>
                                        <p class="text-slate-600 text-sm leading-relaxed">
                                            <?= htmlspecialchars($plat['description']) ?>
                                        </p>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

            <?php endif; ?>
        <?php endforeach; ?>

    </main>

    <footer class="bg-slate-900 text-slate-400 py-8 text-center mt-8">
        <p>&copy; <?= date('Y') ?> RestoConnect.</p>
        <p class="text-sm mt-2"><a href="admin.php" class="hover:text-amber-500 underline focus:outline-none focus:ring-2 focus:ring-amber-500">Accès Restaurateur</a></p>
    </footer>

</body>
</html>