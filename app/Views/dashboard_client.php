<?php $title = 'CLIENT - MA BAGNOLE'; ?>
<?php partial('head'); ?>

<body class="bg-white text-black min-h-screen flex flex-col font-sans uppercase">
    <header class="border-b-4 border-black p-6 bg-white flex justify-between items-center sticky top-0 z-50">
        <h1 class="text-2xl font-black italic tracking-tighter">MB. CLIENT</h1>
        <nav class="space-x-4 font-black text-xs italic">
            <a href="/blog" class="underline">BLOG</a>
            <a href="/vehicules" class="underline">MES VÉHICULES</a>
            <a href="/logout" class="text-red-600">SORTIE</a>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto w-full p-8">
        <div class="mb-12">
            <form class="flex border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
                <input type="text" placeholder="RECHERCHER UN ARTICLE..." class="flex-grow p-5 font-black outline-none italic">
                <button class="bg-black text-white px-10 font-black border-l-4 border-black hover:bg-white hover:text-black transition italic">CHERCHER</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-1 space-y-6">
                <a href="/article/nouveau" class="block bg-black text-white p-8 border-4 border-black text-center hover:bg-white hover:text-black transition">
                    <span class="text-3xl font-black italic underline decoration-4">+ AJOUTER ARTICLE</span>
                </a>
                
                <div class="border-4 border-black p-6">
                    <h3 class="text-xl font-black italic mb-4 border-b-2 border-black pb-2">EXPLORER THÈMES</h3>
                    <ul class="space-y-2 font-bold italic text-sm">
                        <li><a href="/blog" class="hover:line-through"># MÉCANIQUE</a></li>
                        <li><a href="/blog" class="hover:line-through"># ÉLECTRIQUE</a></li>
                        <li><a href="/blog" class="hover:line-through"># GUIDES</a></li>
                    </ul>
                </div>
            </div>
             
            <div class="md:col-span-2 border-4 border-black p-8">
                <h3 class="text-3xl font-black italic mb-8 border-b-4 border-black inline-block">MES DERNIERS COMMENTAIRES</h3>
                <?php if (empty($commentaires)): ?>
        <p class="italic opacity-50">Aucun commentaire trouvé.</p>
    <?php endif; ?>
                <?php foreach($commentaires as $com):?>
                     <div class="space-y-6">
                    <div class="border-2 border-black p-4 bg-gray-50 group">
                        <div class="flex justify-between items-center mb-2 border-b-2 border-black pb-2">
                            
                            <span class="text-[10px] font-black italic underline"> <?= htmlspecialchars($com['titre_com']) ?> </span>
                            <div class="flex gap-4">
                                <a href="/commentaire/<?= (int) $com['id_commentaire'] ?>/modifier" class="text-[10px] font-black italic underline">MODIFIER</a>
                                <form method="POST" action="/commentaire/supprimer" class="inline"
                                      onsubmit="return confirm('Supprimer ce commentaire ?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_commentaire" value="<?= (int) $com['id_commentaire'] ?>">
                                    <button type="submit" class="text-[10px] font-black italic underline text-red-600">SUPPRIMER</button>
                                </form>
                            </div>
                        </div>
                        <p class="font-bold italic"><?= nl2br(htmlspecialchars($com['contenu_com'])) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

            <div class="md:col-span-2 border-4 border-black p-8 mt-8">
                <h3 class="text-3xl font-black italic mb-8 border-b-4 border-black inline-block">MES RÉSERVATIONS</h3>
                <?php if (empty($reservations)): ?>
                    <p class="italic opacity-50">Aucune réservation.</p>
                <?php endif; ?>
                <?php foreach ($reservations as $r): ?>
                    <div class="border-2 border-black p-4 bg-gray-50 mb-4 flex justify-between items-center">
                        <div>
                            <span class="font-black italic"><?= htmlspecialchars($r['modele']) ?></span>
                            <span class="text-[10px] font-bold opacity-60 ml-2"><?= htmlspecialchars($r['immatriculation']) ?></span>
                            <p class="text-xs font-bold italic opacity-70">
                                <?= date('d/m/Y', strtotime($r['date_debut'])) ?> → <?= date('d/m/Y', strtotime($r['date_fin'])) ?>
                                <?= $r['lieu_depart'] ? ' • ' . htmlspecialchars($r['lieu_depart']) : '' ?>
                            </p>
                        </div>
                        <span class="text-[10px] font-black border-2 border-black px-2 py-1"><?= htmlspecialchars($r['statut']) ?></span>
                    </div>
                <?php endforeach; ?>
                <a href="/vehicules" class="inline-block mt-4 text-xs font-black italic underline">VOIR MA FLOTTE →</a>
            </div>

            <div class="md:col-span-2 border-4 border-black p-8 mt-8">
                <h3 class="text-3xl font-black italic mb-8 border-b-4 border-black inline-block">MES AVIS</h3>
                <?php if (empty($avis)): ?>
                    <p class="italic opacity-50">Aucun avis déposé.</p>
                <?php endif; ?>
                <?php foreach ($avis as $a): ?>
                    <div class="border-2 border-black p-4 bg-gray-50 mb-4">
                        <div class="flex justify-between items-center mb-2 border-b-2 border-black pb-2">
                            <span class="font-black italic">
                                <a href="/vehicule/<?= (int) $a['id_vehicule'] ?>" class="underline"><?= htmlspecialchars($a['modele']) ?></a>
                                — <span class="text-yellow-500"><?= str_repeat('★', (int) $a['note']) ?><?= str_repeat('☆', 5 - (int) $a['note']) ?></span>
                            </span>
                            <div class="flex gap-4">
                                <a href="/avis/<?= (int) $a['id'] ?>/modifier" class="text-[10px] font-black italic underline">MODIFIER</a>
                                <form method="POST" action="/avis/supprimer" class="inline"
                                      onsubmit="return confirm('Supprimer cet avis ?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_avis" value="<?= (int) $a['id'] ?>">
                                    <button type="submit" class="text-[10px] font-black italic underline text-red-600">SUPPRIMER</button>
                                </form>
                            </div>
                        </div>
                        <?php if ($a['commentaire']): ?>
                            <p class="text-sm font-bold italic"><?= nl2br(htmlspecialchars($a['commentaire'])) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>
</html>