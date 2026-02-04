<?php $title = 'CATALOGUE - MA BAGNOLE'; ?>
<?php partial('head'); ?>
<body class="bg-white text-black min-h-screen flex flex-col font-sans">
<?php partial('site_header'); ?>


    <main class="flex-grow max-w-7xl mx-auto w-full px-6 py-12">

        <?php if (!empty($erreurs)): ?>
            <div class="border-4 border-red-600 bg-red-100 p-4 mb-8 text-red-700 font-black text-sm">
                <?php foreach ($erreurs as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['flash_bulk'])): ?>
            <div class="border-4 border-green-600 bg-green-100 p-4 mb-8 text-green-700 font-black text-sm">
                <?= htmlspecialchars($_SESSION['flash_bulk']) ?>
                <?php unset($_SESSION['flash_bulk']); ?>
            </div>
        <?php endif; ?>

        <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-6">
            <div>
                <h2 class="text-6xl font-black uppercase leading-none">CATALOGUE<br>VÉHICULES.</h2>
                <p class="text-sm font-bold uppercase mt-2 italic"><?= $total ?> véhicule<?= $total > 1 ? 's' : '' ?> disponible<?= $total > 1 ? 's' : '' ?></p>
            </div>
            <div class="flex gap-3">
                <?php if ($isAdmin): ?>
                <details class="relative">
                    <summary class="bg-black text-white px-6 py-4 font-black uppercase text-sm border-4 border-black hover:bg-white hover:text-black transition shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-none cursor-pointer list-none">
                        + AJOUT EN MASSE
                    </summary>
                    <form method="POST" action="/vehicules" class="absolute right-0 z-30 mt-2 w-[28rem] border-4 border-black bg-white p-6 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] space-y-4">
                        <?= csrf_field() ?>
                        <input type="hidden" name="bulk_vehicules" value="1">
                        <p class="text-[10px] font-black italic">Une ligne par véhicule :<br>MODÈLE | IMMATRICULATION | PRIX/JOUR | ID_CATÉGORIE</p>
                        <textarea name="bulk_data" rows="8" required
                                  placeholder="Toyota Corolla|111-AA-11|300|1&#10;Dacia Logan|222-BB-22|200|2"
                                  class="w-full border-4 border-black p-3 font-mono text-xs outline-none focus:bg-yellow-100"></textarea>
                        <button type="submit" class="w-full bg-black text-white py-3 font-black uppercase text-sm border-4 border-black hover:bg-white hover:text-black transition">INSÉRER TOUTES LES LIGNES</button>
                    </form>
                </details>
                <?php endif; ?>
                <details class="relative">
                    <summary class="bg-black text-white px-8 py-4 font-black uppercase text-xl border-4 border-black hover:bg-white hover:text-black transition shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-none cursor-pointer list-none">
                        + AJOUTER UN VÉHICULE
                    </summary>
                    <form method="POST" action="/vehicules" class="absolute right-0 z-30 mt-2 w-80 border-4 border-black bg-white p-6 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] space-y-4">
                        <?= csrf_field() ?>
                        <input type="hidden" name="add_vehicule" value="1">
                        <input type="text" name="modele" required placeholder="MODÈLE (EX: TOYOTA YARIS)"
                               class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-300">
                        <input type="text" name="immatriculation" required placeholder="IMMATRICULATION"
                               class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-300">
                        <input type="number" name="prix_jour" required min="0" step="0.01" placeholder="PRIX / JOUR (DH)"
                               class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-300">
                        <select name="id_categorie" required class="w-full border-4 border-black p-3 font-black text-sm bg-white">
                            <option value="">-- CATÉGORIE --</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label class="flex items-center gap-2 text-xs font-black italic">
                            <input type="checkbox" name="disponible" checked class="w-4 h-4 accent-black"> DISPONIBLE
                        </label>
                        <button type="submit" class="w-full bg-black text-white py-3 font-black uppercase text-sm border-4 border-black hover:bg-white hover:text-black transition">ENREGISTRER</button>
                    </form>
                </details>
            </div>
        </div>

        <form method="GET" action="/vehicules" class="flex flex-col md:flex-row gap-4 mb-10">
            <input type="text" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="RECHERCHER (MODÈLE, MATICULE, CATÉGORIE)..."
                   class="flex-grow border-4 border-black p-4 font-black text-sm outline-none focus:bg-yellow-100">
            <select name="categorie" class="border-4 border-black p-4 font-black text-sm bg-white">
                <option value="">-- TOUTES CATÉGORIES --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= $idCategorie === (int) $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-black text-white px-8 py-4 font-black text-sm border-4 border-black hover:bg-white hover:text-black transition">FILTRER</button>
            <?php if ($q || $idCategorie): ?>
                <a href="/vehicules" class="bg-white text-black px-8 py-4 font-black text-sm border-4 border-black hover:bg-black hover:text-white transition">RESET</a>
            <?php endif; ?>
        </form>

        <div class="space-y-8">
            <?php if (empty($vehicules)): ?>
                <div class="border-8 border-black border-dashed p-20 text-center">
                    <p class="text-3xl font-black italic opacity-30 uppercase">Aucun véhicule ne correspond à votre recherche.</p>
                </div>
            <?php endif; ?>

            <?php $offset = ($page - 1) * 6; ?>
            <?php foreach ($vehicules as $i => $v): ?>
            <?php $canManage = $isAdmin || (int) $v['id_proprietaire'] === $userId; ?>
            <div class="border-4 border-black p-0 flex flex-col md:flex-row group overflow-hidden <?= $v['disponible'] ? '' : 'opacity-60' ?>">
                <div class="<?= $v['disponible'] ? 'bg-black text-white' : 'bg-white text-black' ?> p-8 flex flex-col justify-center items-center md:w-48 border-b-4 md:border-b-0 md:border-r-4 border-black">
                    <span class="text-4xl font-black italic"><?= str_pad($offset + $i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="text-[10px] font-bold uppercase tracking-widest"><?= $v['disponible'] ? 'Disponible' : 'Indisponible' ?></span>
                </div>
                <div class="flex-grow p-8 bg-white">
                    <div class="flex flex-col md:flex-row justify-between gap-4">
                        <div>
                            <h3 class="text-4xl font-black uppercase tracking-tighter"><?= htmlspecialchars($v['modele']) ?></h3>
                            <p class="font-mono text-lg uppercase font-bold italic opacity-60">Matricule : <?= htmlspecialchars($v['immatriculation']) ?></p>
                            <p class="text-xs font-black uppercase italic mt-1">#<?= htmlspecialchars($v['categorie_nom']) ?><?= $isAdmin ? ' • ' . htmlspecialchars($v['proprietaire_nom']) : '' ?></p>
                        </div>
                        <div class="grid grid-cols-2 gap-8 text-right">
                            <div>
                                <p class="text-[10px] font-black uppercase italic">Prix / jour</p>
                                <p class="text-2xl font-black"><?= number_format((float) $v['prix_jour'], 0) ?> DH</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase italic">Statut</p>
                                <p class="text-2xl font-black italic"><?= $v['disponible'] ? 'OK' : 'OFF' ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex gap-4 items-center">
                        <a href="/vehicule/<?= (int) $v['id'] ?>" class="border-2 border-black px-6 py-2 font-black uppercase text-xs hover:bg-black hover:text-white transition">Fiche Technique</a>
                        <?php if ($canManage): ?>
                        <a href="/vehicule/<?= (int) $v['id'] ?>/modifier" class="border-2 border-black px-6 py-2 font-black uppercase text-xs hover:bg-black hover:text-white transition">Modifier</a>
                        <form method="POST" action="/vehicules" class="inline ml-auto"
                              onsubmit="return confirm('Supprimer ce véhicule ?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="delete_vehicule" value="<?= (int) $v['id'] ?>">
                            <button type="submit" class="text-xs font-black uppercase hover:underline text-red-600 italic">Supprimer</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>

        <?php if ($pages > 1): ?>
        <nav class="flex justify-center gap-3 mt-12">
            <?php
            $qs = http_build_query(array_filter(['q' => $q, 'categorie' => $idCategorie]));
            $base = '/vehicules' . ($qs ? '?' . $qs . '&' : '?');
            ?>
            <?php if ($page > 1): ?>
                <a href="<?= $base ?>page=<?= $page - 1 ?>" class="border-4 border-black px-5 py-2 font-black text-sm hover:bg-black hover:text-white transition">← PRÉCÉDENT</a>
            <?php endif; ?>
            <?php for ($p = 1; $p <= $pages; $p++): ?>
                <a href="<?= $base ?>page=<?= $p ?>"
                   class="border-4 border-black px-4 py-2 font-black text-sm <?= $p === $page ? 'bg-black text-white' : 'hover:bg-black hover:text-white' ?> transition"><?= $p ?></a>
            <?php endfor; ?>
            <?php if ($page < $pages): ?>
                <a href="<?= $base ?>page=<?= $page + 1 ?>" class="border-4 border-black px-5 py-2 font-black text-sm hover:bg-black hover:text-white transition">SUIVANT →</a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </main>

    <?php partial('site_footer'); ?>
