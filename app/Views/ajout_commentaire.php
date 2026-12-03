<?php $title = $article['titre_article'] . ' - COMMENTAIRE - MA BAGNOLE'; ?>
<?php partial('head'); ?>
<body class="bg-white text-black font-sans uppercase">
<?php partial('site_header'); ?>

    <section class="max-w-4xl mx-auto p-8 mb-20">
        <div class="mb-12 border-l-8 border-black pl-6">
            <h2 class="text-5xl font-black italic uppercase leading-none">Feedback.</h2>
            <p class="font-bold opacity-50 italic mt-2">Partagez votre expertise technique.</p>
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
                Commentaire ajouté avec succès Merci pour votre Feedback
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-10">
            <?= csrf_field() ?>

            <div class="bg-white border-8 border-black p-8 shadow-[15px_15px_0px_0px_rgba(0,0,0,1)]">
                <div class="grid grid-cols-1 gap-8">

                    <div class="flex flex-col">
                        <label for="titre_com" class="text-xs font-black italic mb-2">Sujet_du_message :</label>
                        <input type="text"
                            name="titre_com"
                            id="titre_com"
                            required
                            placeholder="EX: RÉPONSE SUR L'ALLUMAGE"
                            class="border-4 border-black p-4 text-xl font-black placeholder:opacity-20 focus:bg-yellow-300 outline-none transition-colors">
                    </div>

                    <div class="flex flex-col">
                        <label for="contenu_com" class="text-xs font-black italic mb-2">Commentaire (Brut) :</label>
                        <textarea name="contenu_com"
                            id="contenu_com"
                            rows="6"
                            required
                            placeholder="VOTRE ANALYSE..."
                            class="border-4 border-black p-6 font-bold italic leading-relaxed focus:bg-gray-50 outline-none resize-none"></textarea>
                    </div>

                </div>
            </div>

            <div class="pt-4">
                <button type="submit" name="submit_comment"
                    class="w-full md:w-auto bg-black text-white border-8 border-black px-12 py-5 text-2xl font-black italic uppercase hover:bg-white hover:text-black transition-all shadow-[10px_10px_0px_0px_rgba(0,0,0,0.2)] active:shadow-none active:translate-x-1 active:translate-y-1">
                    Poster_Commentaire→
                </button>
            </div>
        </form>


    </section>
    <?php partial('site_footer'); ?>
