<?php
/*
|----------------------------------------------------------
| HEADER.PHP — Barre de navigation principale
| Inclus dans toutes les pages de l'application
|----------------------------------------------------------
*/
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockFlow</title>
    
    <!-- Tailwind CSS : framework CSS utilitaire -->
    <!-- Chaque classe = une propriété CSS précise -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide : bibliothèque d'icônes -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<!-- 
    bg-gray-100  → fond gris clair pour toute la page
    min-h-screen → hauteur minimum = 100% de l'écran
-->
<body class="bg-gray-100 min-h-screen">

<!-- 
    BARRE DE NAVIGATION
    bg-white        → fond blanc
    shadow-sm       → légère ombre en dessous
    border-b        → bordure uniquement en bas
    border-gray-200 → couleur de la bordure : gris clair
-->
<nav class="bg-white shadow-sm border-b border-gray-200">

    <!-- 
        CONTENEUR PRINCIPAL
        max-w-7xl      → largeur maximum : 1280px
        mx-auto        → centré horizontalement
        px-4           → padding gauche/droite : 16px
        py-3           → padding haut/bas : 12px
        flex           → disposition en ligne (flexbox)
        items-center   → éléments centrés verticalement
        justify-between→ espace maximum entre les éléments
    -->
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

        <!-- 
            LOGO
            flex        → disposition en ligne
            items-center→ centré verticalement
            gap-2       → espace de 8px entre les éléments
        -->
        <div class="flex items-center gap-2">
            <!-- 
                text-blue-600 → couleur bleu
                font-bold     → texte en gras
                text-xl       → taille de texte : 20px
            -->
            <span class="text-blue-600 font-bold text-xl">StockFlow</span>
        </div>

        <!-- 
            MENU DE NAVIGATION
            flex        → disposition en ligne
            items-center→ centré verticalement
            gap-6       → espace de 24px entre les liens
        -->
        <div class="flex items-center gap-6">

            <!-- 
                text-gray-600       → couleur gris moyen
                hover:text-blue-600 → au survol : devient bleu
                text-sm             → taille texte : 14px
                font-medium         → poids de police : 500
            -->
            <a href="?page=dashboard"
               class="text-gray-600 hover:text-blue-600 text-sm font-medium">
                Dashboard
            </a>

            <a href="?page=produits"
               class="text-gray-600 hover:text-blue-600 text-sm font-medium">
                Produits
            </a>

            <a href="?page=ventes"
               class="text-gray-600 hover:text-blue-600 text-sm font-medium">
                Ventes
            </a>

            <a href="?page=clients"
               class="text-gray-600 hover:text-blue-600 text-sm font-medium">
                Clients
            </a>

            <a href="?page=approvisionnement"
               class="text-gray-600 hover:text-blue-600 text-sm font-medium">
                Stock
            </a>

            <!-- 
                LIENS VISIBLES UNIQUEMENT PAR LE GÉRANT
                isset()  → vérifie si la variable existe
                Si l'utilisateur est gérant → affiche ces liens
                Si l'utilisateur est vendeur → ces liens sont cachés
            -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'gerant') : ?>

            <a href="?page=categories"
               class="text-gray-600 hover:text-blue-600 text-sm font-medium">
                Catégories
            </a>

            <a href="?page=users"
               class="text-gray-600 hover:text-blue-600 text-sm font-medium">
                Utilisateurs
            </a>

            <?php endif; ?>

        </div>

        <!-- 
            SECTION UTILISATEUR CONNECTÉ
            flex        → disposition en ligne
            items-center→ centré verticalement
            gap-3       → espace de 12px entre les éléments
        -->
        <div class="flex items-center gap-3">

            <!-- 
                text-sm      → taille texte : 14px
                text-gray-500→ couleur gris moyen clair
            -->
            <span class="text-sm text-gray-500">
                <!-- Affiche le nom de l'utilisateur connecté depuis la session -->
                👤 <?php echo htmlspecialchars($_SESSION['user_nom'] ?? 'Utilisateur'); ?>
            </span>

            <!-- 
                BOUTON DÉCONNEXION
                bg-red-50      → fond rouge très clair
                text-red-600   → texte rouge
                px-3           → padding gauche/droite : 12px
                py-1           → padding haut/bas : 4px
                rounded-lg     → coins arrondis
                text-sm        → taille texte : 14px
                hover:bg-red-100→ au survol : fond rouge un peu plus foncé
            -->
            <a href="?page=logout"
               class="bg-red-50 text-red-600 px-3 py-1 rounded-lg text-sm hover:bg-red-100">
                Déconnexion
            </a>

        </div>

    </div>
</nav>

<!-- 
    CONTENU PRINCIPAL
    Toutes les pages s'affichent à l'intérieur de cette balise
    max-w-7xl  → largeur maximum : 1280px
    mx-auto    → centré horizontalement
    px-4       → padding gauche/droite : 16px
    py-6       → padding haut/bas : 24px
-->
<main class="max-w-7xl mx-auto px-4 py-6">