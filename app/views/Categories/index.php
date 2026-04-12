<?php include 'app/views/layouts/header.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Catégories</h1>
    <a href="?page=categories&action=create"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
        + Nouvelle catégorie
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 text-gray-600">Nom</th>
                <th class="text-left px-4 py-3 text-gray-600">Catégorie parente</th>
                <th class="text-left px-4 py-3 text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $categorie) : ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">
                    <?php echo htmlspecialchars($categorie['nom']); ?>
                </td>
                <td class="px-4 py-3 text-gray-500">
                    <?php echo $categorie['nom_parent']
                        ? htmlspecialchars($categorie['nom_parent'])
                        : '<span class="text-gray-300">—</span>'; ?>
                </td>
                <td class="px-4 py-3">
                    <a href="?page=categories&action=delete&id=<?php echo $categorie['id']; ?>"
                       onclick="return confirm('Supprimer cette catégorie ?')"
                       class="text-red-500 hover:text-red-700 text-xs">
                        Supprimer
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'app/views/layouts/footer.php'; ?>