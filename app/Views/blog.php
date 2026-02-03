<?php $title = 'MA BAGNOLE - BLOG'; ?>
<?php partial('head'); ?>
<body class="bg-white text-black font-sans uppercase">
<?php partial('site_header'); ?>


    <main class="max-w-7xl mx-auto p-8">
        
        <div class="mb-16">
            <h1 class="text-8xl font-black leading-none italic underline decoration-8">L'ARCHIVE.</h1>
            <p class="text-xl font-bold mt-4 opacity-60">Filtrez par Theme ou recherchez par titre.</p>
        </div>

        <section class="mb-12">
            <form action="/blog" method="GET" class="flex flex-col md:flex-row gap-4">
                <?php if($idTheme): ?>
                    <input type="hidden" name="theme" value="<?= $idTheme ?>">
                <?php endif; ?>

                <div class="relative flex-grow">
                    <input type="text" 
                           name="search" 
                           value="<?= htmlspecialchars($recherche) ?>" 
                           placeholder="RECHERCHER UN DOSSIER (EX: MOTEUR, SKYLINE...)" 
                           class="w-full border-4 border-black p-4 font-black italic placeholder:text-gray-400 focus:bg-yellow-400 outline-none transition-colors">
                </div>
                
                <button type="submit" class="bg-black text-white px-8 py-4 font-black hover:bg-white hover:text-black border-4 border-black transition-all shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] active:shadow-none">
                    RECHERCHER
                </button>

                <?php if(!empty($recherche) || $idTheme): ?>
                    <a href="/blog" class="border-4 border-black p-4 text-center font-black hover:bg-gray-100 italic text-xs flex items-center">Tous les articles</a>
                <?php endif; ?>
            </form>
        </section>

        <section class="mb-16">
            <div class="flex items-start gap-6 overflow-x-auto pb-8 scrollbar-custom">
                <div class="bg-black text-white p-4 shrink-0 border-4 border-black sticky left-0 z-20">
                    <span class="font-black text-xs italic uppercase">Catégories :</span>
                </div>
                   
                <div class="flex flex-nowrap gap-6">
                    <?php if (!empty($listTheme)): ?>
                        <?php foreach ($listTheme as $theme): ?>
                            <div class="group relative shrink-0">
                                <a href="?theme=<?= $theme['id_theme'] ?><?= !empty($recherche) ? '&search='.urlencode($recherche) : '' ?>" 
                                   class="<?= ($idTheme == $theme['id_theme']) ? 'bg-black text-white' : 'bg-white text-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]' ?> border-4 border-black px-8 py-4 font-black text-sm italic hover:bg-black hover:text-white transition-all block">
                                    #<?= htmlspecialchars($theme['titre_theme']) ?>
                                </a>
                                
                                <?php if(!empty($theme['description_theme'])): ?>
                                <div class="hidden group-hover:block absolute z-30 top-full left-0 mt-2 w-64 bg-white border-4 border-black p-3 text-[10px] font-bold lowercase shadow-[10px_10px_0px_0px_rgba(0,0,0,1)]">
                                    <?= htmlspecialchars($theme['description_theme']) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <?php if ($erreur): ?>
                <div class="col-span-full border-4 border-red-600 p-6 text-red-600 font-black">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($articles)): ?>
                <?php foreach ($articles as $art): ?>
                    <article class="brutalist-card border-8 border-black p-8 bg-white transition-all flex flex-col group">
                        <div class="flex justify-between items-start mb-6">
                            <span class="bg-black text-white px-3 py-1 text-xs font-black italic uppercase">
                                <?= htmlspecialchars($art['titre_theme']) ?>
                            </span>
                            <span class="text-xs font-black opacity-30 italic">
                                <?= date('d.m.Y', strtotime($art['date_publication'])) ?>
                            </span>
                        </div>

                        <h2 class="text-4xl font-black mb-6 leading-tight italic uppercase">
                            <?= htmlspecialchars($art['titre_article']) ?>
                        </h2>
                        
                        <p class="text-md font-bold mb-10 opacity-70 flex-grow italic">
                            <?= mb_strimwidth(htmlspecialchars($art['contenu']), 0, 180, "...") ?>
                        </p>

                        <a href="/article/<?= $art['id_article'] ?>" 
                           class="border-4 border-black py-4 text-center font-black text-lg hover:bg-black hover:text-white transition italic uppercase">
                            Ouvrir le dossier →
                        </a>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full border-8 border-black border-dashed p-32 text-center bg-gray-50">
                    <p class="text-4xl font-black italic opacity-20 uppercase tracking-widest">
                        <?= (!empty($recherche)) ? "Aucun résultat pour : ".htmlspecialchars($recherche) : "Archive vide." ?>
                    </p>
                    <a href="/blog" class="mt-4 inline-block underline font-black">Retourner à l'index</a>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($totalPages > 1): ?>
        <nav class="flex justify-center gap-3 mb-16">
            <?php
            $qs = http_build_query(array_filter([
                'theme' => $idTheme,
                'search' => $recherche !== '' ? $recherche : null,
            ]));
            $base = '/blog' . ($qs ? '?' . $qs . '&' : '?');
            ?>
            <?php if ($page > 1): ?>
                <a href="<?= $base ?>page=<?= $page - 1 ?>" class="border-4 border-black px-5 py-2 font-black text-sm hover:bg-black hover:text-white transition">← PRÉCÉDENT</a>
            <?php endif; ?>
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="<?= $base ?>page=<?= $p ?>"
                   class="border-4 border-black px-4 py-2 font-black text-sm <?= $p === $page ? 'bg-black text-white' : 'hover:bg-black hover:text-white' ?> transition"><?= $p ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="<?= $base ?>page=<?= $page + 1 ?>" class="border-4 border-black px-5 py-2 font-black text-sm hover:bg-black hover:text-white transition">SUIVANT →</a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </main>

    <?php partial('site_footer'); ?>
