<?php partial('head', ['title' => 'MODIFIER MON AVIS - MA BAGNole']); ?>
<?php partial('site_header'); ?>

<main class="max-w-2xl mx-auto px-6 py-12">
    <a href="/vehicule/<?= (int) $avis['id_vehicule'] ?>" class="text-sm font-black italic underline decoration-2 mb-8 inline-block">← RETOUR À LA FICHE</a>

    <h1 class="text-5xl font-black uppercase mb-2">MODIFIER L'AVIS</h1>
    <p class="font-bold italic opacity-60 mb-10">Votre évaluation sera visible par tous les conducteurs.</p>

    <?php if (!empty($erreurs)): ?>
        <div class="border-4 border-red-600 bg-red-100 p-4 mb-8 text-red-700 font-black text-sm">
            <?php foreach ($erreurs as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/avis/<?= (int) $avis['id'] ?>/modifier" class="border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] bg-white space-y-8">
        <?= csrf_field() ?>

        <div>
            <label class="block text-xs font-black italic mb-2">NOTE (1 à 5) :</label>
            <select name="note" required class="w-full border-4 border-black p-3 font-black bg-white">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?= $i ?>" <?= (int) $avis['note'] === $i ? 'selected' : '' ?>><?= $i ?>/5 <?= str_repeat('★', $i) ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div>
            <label class="block text-xs font-black italic mb-2">COMMENTAIRE :</label>
            <textarea name="commentaire" rows="5" required
                      class="w-full border-4 border-black p-4 font-bold outline-none focus:bg-yellow-100"
                      placeholder="Partagez votre expérience..."><?= htmlspecialchars($avis['commentaire'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="w-full bg-black text-white py-4 font-black uppercase border-4 border-black hover:bg-white hover:text-black transition">
            ENREGISTRER LES MODIFICATIONS
        </button>
    </form>
</main>

<?php partial('site_footer'); ?>
