<?php include 'app/views/layouts/header.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Utilisateurs</h1>
    <a href="?page=users&action=create"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
        + Nouvel utilisateur
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 text-gray-600">Nom</th>
                <th class="text-left px-4 py-3 text-gray-600">Email</th>
                <th class="text-left px-4 py-3 text-gray-600">Rôle</th>
                <th class="text-left px-4 py-3 text-gray-600">Date création</th>
                <th class="text-left px-4 py-3 text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user) : ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">
                    <?php echo htmlspecialchars($user['nom']); ?>
                </td>
                <td class="px-4 py-3 text-gray-600">
                    <?php echo htmlspecialchars($user['email'] ?? '-'); ?>
                </td>
                <td class="px-4 py-3">
                    <?php if ($user['role'] === 'gerant') : ?>
                        <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded-full text-xs">
                            Gérant
                        </span>
                    <?php else : ?>
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs">
                            Vendeur
                        </span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 text-gray-500">
                    <?php echo date('d/m/Y', strtotime($user['date_creation'])); ?>
                </td>
                <td class="px-4 py-3">
                    <?php if ($user['id'] != $_SESSION['user_id']) : ?>
                    <a href="?page=users&action=delete&id=<?php echo $user['id']; ?>"
                       onclick="return confirm('Supprimer cet utilisateur ?')"
                       class="text-red-500 hover:text-red-700 text-xs">
                        Supprimer
                    </a>
                    <?php else : ?>
                    <span class="text-gray-300 text-xs">Vous</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'app/views/layouts/footer.php'; ?>