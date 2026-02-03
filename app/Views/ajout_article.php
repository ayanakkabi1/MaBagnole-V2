<?php $title = 'Nouvel article - MA BAGNOLE'; ?>
<?php partial('head'); ?>
<body class="bg-white text-black font-sans uppercase">
<?php partial('site_header'); ?>

    <main class="max-w-4xl mx-auto p-8">
        <div class="mb-12 border-l-8 border-black pl-6">
            <h1 class="text-6xl font-black italic uppercase leading-none">Nouveau_article.</h1>
            <p class="font-bold opacity-50 italic mt-2">Ajouter votre propre article.</p>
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
        Article ajouté avec succès 
    </div>
<?php endif; ?>

        <form method="POST" class="space-y-10">
            <?= csrf_field() ?>

            <div class="bg-white border-8 border-black p-8 shadow-[15px_15px_0px_0px_rgba(0,0,0,1)]">

                <div class="grid grid-cols-1 gap-8">
                    <div class="flex flex-col">
                        <label for="titre_article" class="text-xs font-black italic mb-2">Titre_article :</label>
                        <input type="text"
                            id="titre_article"
                            name="titre_article"
                            required
                            placeholder="EX: RÉGLAGE CARBURATEUR DOUBLE CORPS"
                            class="border-4 border-black p-4 text-xl font-black placeholder:opacity-20 focus:bg-yellow-300 outline-none transition-colors">
                    </div>

                    <div class="flex flex-col">
                        <label for="id_theme" class="text-xs font-black italic mb-2">CATÉGORIE_THÉMATIQUE :</label>
                        <select id="id_theme"
                            name="id_theme"
                            required
                            class="border-4 border-black p-4 font-black italic bg-white focus:bg-black focus:text-white outline-none cursor-pointer transition-all">
                            <option value="">-- SÉLECTIONNER UN THÈME --</option>
                            <?php foreach ($listTheme as $theme): ?>
                                <option value="<?= $theme['id_theme'] ?>">
                                    #<?= strtoupper(htmlspecialchars($theme['titre_theme'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white border-8 border-black p-8 shadow-[15px_15px_0px_0px_rgba(0,0,0,1)]">
                <div class="flex flex-col">
                    <label for="contenu" class="text-xs font-black italic mb-2">CORPS_DU_TEXTE (MAX 5000 CARACTÈRES) :</label>
                    <textarea id="contenu"
                        name="contenu"
                        rows="12"
                        required
                        placeholder="DÉTAILLEZ VOTRE ANALYSE TECHNIQUE ICI..."
                        class="border-4 border-black p-6 font-bold italic leading-relaxed focus:bg-gray-50 outline-none resize-none"></textarea>
                    <div class="mt-2 text-[10px] font-black opacity-30 text-right uppercase">Encodage_UTF-8_Requis</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white border-8 border-black p-6 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)]">
                    <label for="tags" class="text-xs font-black !italic mb-2 block">TAGS (SÉPARÉS PAR DES VIRGULES) :</label>
                    <input type="text"
                        id="tags"
                        name="tags"
                        placeholder="MOTEUR, V8, TUTO, RUST"
                        class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:border-blue-600">
                </div>


            </div>
      
            <div class="pt-10">
                <button type="submit"
                    class="w-full bg-black text-white border-8 border-black p-6 text-3xl font-black italic uppercase hover:bg-white hover:text-black transition-all shadow-[20px_20px_0px_0px_rgba(0,0,0,0.2)] active:shadow-none active:translate-x-2 active:translate-y-2">
                    Submit→
                </button>
            </div>
        </form>
        

    </main>
    <?php partial('site_footer'); ?>
