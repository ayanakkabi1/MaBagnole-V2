<?php $title = 'Modifier commentaire - MA BAGNOLE'; ?>
<?php partial('head'); ?>
<body class="bg-white text-black font-sans uppercase">
<?php partial('site_header'); ?>


<section class="max-w-4xl mx-auto p-8 mb-20">

    <div class="mb-12 border-l-8 border-black pl-6">
        <h2 class="text-5xl font-black italic leading-none">Modifier le commentaire</h2>
        <p class="font-bold opacity-50 italic mt-2">Mettez à jour votre feedback.</p>
    </div>

    <?php if (!empty($erreurs)): ?>
        <div class="border-4 border-red-600 bg-red-100 p-4 mb-6">
            <ul class="text-red-700 font-bold text-sm">
                <?php foreach ($erreurs as $erreur): ?>
                    <li>• <?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="border-4 border-green-600 bg-green-100 p-4 mb-6">
            Commentaire modifié avec succès
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-10">
        <?= csrf_field() ?>
        <input type="hidden" name="id_commentaire" value="<?= (int) $idCom ?>">

        <div class="bg-white border-8 border-black p-8 shadow-[15px_15px_0px_0px_rgba(0,0,0,1)]">
            <div class="grid grid-cols-1 gap-8">

                <div class="flex flex-col">
                    <label class="text-xs font-black italic mb-2">Sujet du message</label>
                    <input type="text"
                           name="titre_com"
                           value="<?= htmlspecialchars($com['titre_com']) ?>"
                           required
                           class="border-4 border-black p-4 text-xl font-black outline-none">
                </div>

                <div class="flex flex-col">
                    <label class="text-xs font-black italic mb-2">Commentaire</label>
                    <textarea name="contenu_com"
                              rows="6"
                              required
                              class="border-4 border-black p-6 font-bold italic outline-none resize-none"><?= htmlspecialchars($com['contenu_com']) ?></textarea>
                </div>

            </div>
        </div>

        <button type="submit"
                name="submit_comment"
                class="bg-black text-white border-8 border-black px-12 py-5 text-2xl font-black italic uppercase hover:bg-white hover:text-black transition-all">
            Modifier_Commentaire →
        </button>

    </form>

</section>

<?php partial('site_footer'); ?>
