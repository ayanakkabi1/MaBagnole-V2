<?php $title = $article['titre_article'] . ' - MA BAGNOLE'; ?>
<?php partial('head'); ?>
<body class="bg-white text-black font-sans uppercase">
<?php partial('site_header'); ?>

    
    <main class="max-w-4xl mx-auto p-8 pt-16">

        <a href="/blog" class="text-sm font-black italic underline decoration-2 mb-8 inline-block">← RETOUR AUX ARCHIVES</a>

        <div class="mb-12">
            <div class="flex items-center gap-4 mb-6">
                <span class="bg-black text-white px-3 py-1 text-xs font-black italic">
                    #<?= htmlspecialchars($article['titre_theme']) ?>
                </span>
                <span class="text-xs font-bold opacity-40">
                    PUBLIÉ LE : <?= date('d/m/Y', strtotime($article['date_publication'])) ?>
                </span>
            </div>

            <h1 class="text-7xl font-black leading-none italic uppercase border-l-8 border-black pl-8 mb-8">
                <?= htmlspecialchars($article['titre_article']) ?>
            </h1>

            <?php if(!empty($article['tags'])): ?>
            <div class="flex flex-wrap gap-2">
                <?php foreach(explode(',', $article['tags']) as $tag): ?>
                    <span class="border-2 border-black px-2 py-1 text-[10px] font-black italic">
                        [ <?= trim($tag) ?> ]
                    </span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <article class="border-8 border-black p-10 bg-white shadow-[20px_20px_0px_0px_rgba(0,0,0,1)] mb-20">
            <div class="text-xl font-bold leading-relaxed italic opacity-80 normal-case">
                <?= nl2br(htmlspecialchars($article['contenu'])) ?>
            </div>
        </article>

        <section class="border-t-8 border-black pt-12 mb-32 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="max-w-xs">
                <p class="text-xs font-black opacity-40 italic uppercase">Fin du dossier technique. Les informations présentées ici sont archivées pour la communauté "MA BAGNOLE".</p>
            </div>
            <a href="/blog?theme=<?= $article['id_theme'] ?>" 
               class="bg-black text-white border-4 border-black px-10 py-5 font-black text-xl hover:bg-white hover:text-black transition-all italic">
                VOIR PLUS DE #<?= htmlspecialchars($article['titre_theme']) ?>
            </a>
        </section>

    </main>
    <section class="mt-20 mb-32">
    <div class="flex items-center gap-4 mb-10">
        <h3 class="text-4xl font-black italic uppercase">Feedback_Client.</h3>
        <span class="bg-black text-white px-3 py-1 font-black text-sm">
            <?= count($commentaires) ?>
        </span>
    </div>

    <div class="space-y-8">
        <?php if (!empty($commentaires)): ?>
            <?php foreach ($commentaires as $com): ?>
                <div class="border-4 border-black p-6 bg-white shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] flex gap-6">
                    <div class="shrink-0 w-12 h-12 bg-yellow-400 border-4 border-black flex items-center justify-center font-black text-xl">
                        <?= strtoupper(substr(htmlspecialchars($com['titre_com'] ?? 'A'), 0, 1)) ?>
                    </div>

                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-black italic text-lg uppercase">
                                <?= htmlspecialchars($com['titre_com'] ?? 'Anonyme') ?>
                            </span>
                            <span class="text-[10px] font-bold opacity-40">
                                <?= date($com['date_commentaire']) ?>
                            </span>
                        </div>
                        <p class="font-bold text-sm italic opacity-80 normal-case leading-relaxed">
                            <?= htmlspecialchars($com['contenu_com']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="border-4 border-black border-dashed p-12 text-center">
                <p class="font-black italic opacity-30 uppercase">Aucune transmission reçue pour ce dossier.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-12">
        <a href="/article/<?= (int) $article['id_article'] ?>/commentaire" class="text-black border-4 border-black px-8 py-4 font-black italic hover:bg-black hover:text-white transition-all shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] active:shadow-none">
            + RÉDIGER_UN_COMMENTAIRE
        </a>
        
    </div>
</section>
    <?php partial('site_footer'); ?>
