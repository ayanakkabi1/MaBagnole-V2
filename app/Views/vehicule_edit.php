<?php partial('head', ['title' => 'MODIFIER VÉHICULE - MA BAGNOLE']); ?>
<body class="bg-white text-black min-h-screen flex flex-col font-sans uppercase">
<?php partial('site_header'); ?>

<main class="max-w-2xl mx-auto w-full px-6 py-12">
    <a href="/vehicule/<?= (int) $v['id'] ?>" class="text-sm font-black italic underline decoration-2 mb-8 inline-block">← RETOUR À LA FICHE</a>

    <h1 class="text-5xl font-black uppercase mb-10">MODIFIER<br>LE VÉHICULE.</h1>

    <?php if (!empty($erreurs)): ?>
        <div class="border-4 border-red-600 bg-red-100 p-4 mb-8 text-red-700 font-black text-sm">
            <?php foreach ($erreurs as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/vehicule/<?= (int) $v['id'] ?>/modifier" class="border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] bg-white space-y-6">
        <?= csrf_field() ?>

        <div>
            <label class="block text-[10px] font-black italic mb-1">MODÈLE</label>
            <input type="text" name="modele" required value="<?= htmlspecialchars($v['modele']) ?>"
                   class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-100">
        </div>
        <div>
            <label class="block text-[10px] font-black italic mb-1">IMMATRICULATION</label>
            <input type="text" name="immatriculation" required value="<?= htmlspecialchars($v['immatriculation']) ?>"
                   class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-100">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] font-black italic mb-1">PRIX / JOUR (DH)</label>
                <input type="number" name="prix_jour" required min="0" step="0.01" value="<?= htmlspecialchars((string) $v['prix_jour']) ?>"
                       class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-100">
            </div>
            <div>
                <label class="block text-[10px] font-black italic mb-1">CATÉGORIE</label>
                <select name="id_categorie" required class="w-full border-4 border-black p-3 font-black text-sm bg-white">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (int) $v['id_categorie'] === (int) $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <label class="flex items-center gap-2 text-xs font-black italic">
            <input type="checkbox" name="disponible" <?= $v['disponible'] ? 'checked' : '' ?> class="w-4 h-4 accent-black"> DISPONIBLE À LA LOCATION
        </label>

        <button type="submit" class="w-full bg-black text-white py-4 font-black uppercase border-4 border-black hover:bg-white hover:text-black transition">
            ENREGISTRER LES MODIFICATIONS
        </button>
    </form>
</main>

<?php partial('site_footer'); ?>
