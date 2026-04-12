<?php include 'app/views/layouts/header.php'; ?>

<div class="max-w-lg mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="?page=categories" class="text-gray-400 hover:text-gray-600">←</a>
        <h1 class="text-2xl font-bold text-gray-800">Nouvelle catégorie</h1>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">

        <?php if (!empty($error)) : ?>
        <div class="bg-red-50 border border-red-200 text-red-600 rounded-lg px-4 py-3 mb-6 text-sm">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="?page=categories&action=create">

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nom de la catégorie *
                </label>
                <input type="text" name="nom"
                    value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>"
                    placeholder="Ex: Alimentation"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Catégorie parente (optionnel)
                </label>
                <select name="id_parent"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">— Catégorie principale —</option>
                    <?php foreach ($principales as $p) : ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo htmlspecialchars($p['nom']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 bg-blue-600 text-white py-2.5 rounded-lg text-sm font-medium hover:bg-blue-700">
                    Créer la catégorie
                </button>
                <a href="?page=categories"
                    class="flex-1 text-center border border-gray-300 text-gray-600 py-2.5 rounded-lg text-sm hover:bg-gray-50">
                    Annuler
                </a>
            </div>

        </form>
    </div>
</div>

<?php include 'app/views/layouts/footer.php'; ?>