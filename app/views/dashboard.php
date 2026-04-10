<?php include 'app/views/layouts/header.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
    <span class="text-sm text-gray-500">
        <?php echo date('d/m/Y'); ?>
    </span>
</div>

<!-- Cartes statistiques -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Ventes aujourd'hui</p>
        <p class="text-3xl font-bold text-blue-600 mt-1">0</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Chiffre d'affaires</p>
        <p class="text-3xl font-bold text-green-600 mt-1">0 F</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Produits en stock</p>
        <p class="text-3xl font-bold text-purple-600 mt-1">0</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Alertes stock</p>
        <p class="text-3xl font-bold text-red-600 mt-1">0</p>
    </div>

</div>

<!-- Message de bienvenue -->
<div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
    <h2 class="text-lg font-semibold text-gray-700 mb-2">
        Bienvenue sur StockFlow 👋
    </h2>
    <p class="text-gray-500 text-sm">
        Votre application de gestion de stock et facturation.
    </p>
</div>

<?php include 'app/views/layouts/footer.php'; ?>