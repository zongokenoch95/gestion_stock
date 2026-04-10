<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockFlow</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Icônes -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navbar -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        
        <!-- Logo -->
        <div class="flex items-center gap-2">
            <span class="text-blue-600 font-bold text-xl">StockFlow</span>
        </div>

        <!-- Menu -->
        <div class="flex items-center gap-6">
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
        </div>

        <!-- Utilisateur connecté -->
        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-500">
                👤 <?php echo $_SESSION['user_nom'] ?? 'Utilisateur'; ?>
            </span>
            <a href="?page=logout" 
               class="bg-red-50 text-red-600 px-3 py-1 rounded-lg text-sm hover:bg-red-100">
                Déconnexion
            </a>
        </div>

    </div>
</nav>

<!-- Contenu principal -->
<main class="max-w-7xl mx-auto px-4 py-6">