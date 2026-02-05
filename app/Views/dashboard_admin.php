<?php $title = 'ADMIN - MA BAGNOLE'; ?>
<?php partial('head'); ?>


<body class="bg-white text-black min-h-screen flex flex-col font-sans uppercase">

<header class="border-b-4 border-black p-6 bg-black text-white flex justify-between items-center">
    <h1 class="text-2xl font-black italic tracking-tighter">MB. ROOT_ACCESS</h1>
    <div class="flex items-center gap-6 text-[10px] font-black">
        <span>ADMIN : <?= htmlspecialchars($_SESSION['client_nom']) ?></span>
        <a href="/logout" class="bg-red-600 px-3 py-1 border-2 border-red-600 hover:bg-white hover:text-red-600 transition">
            QUITTER
        </a>
    </div>
</header>

<div class="flex flex-col md:flex-row flex-grow">

    <aside class="w-full md:w-64 border-r-4 border-black p-6 space-y-2 bg-gray-50">
        <a href="/admin" class="block bg-black text-white p-3 font-black text-xs">VUE GLOBALE</a>
    </aside>

    <main class="flex-grow p-8">

        <h2 class="text-5xl font-black mb-12 italic underline decoration-8">CONSOLE ADMIN</h2>

        <?php if (!empty($flash)): ?>
            <div class="border-4 border-yellow-500 bg-yellow-100 p-4 mb-8 text-yellow-800 font-black text-sm">
                <?= htmlspecialchars($flash) ?>
            </div>
        <?php endif; ?>

        <section class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-12">
            <div class="border-4 border-black p-4 font-black">
                Articles <span class="block text-2xl"><?= $totalArticles ?></span>
            </div>
            <div class="border-4 border-black p-4 font-black">
                Commentaires <span class="block text-2xl"><?= $totalCommentaires ?></span>
            </div>
            <div class="border-4 border-black p-4 font-black">
                Véhicules <span class="block text-2xl"><?= $stats['vehicules'] ?></span>
            </div>
            <div class="border-4 border-black p-4 font-black">
                Disponibles <span class="block text-2xl"><?= $stats['vehicules_disponibles'] ?></span>
            </div>
            <div class="border-4 border-black p-4 font-black">
                Réservations <span class="block text-2xl"><?= $stats['reservations'] ?></span>
            </div>
            <div class="border-4 border-black p-4 font-black">
                Confirmées <span class="block text-2xl"><?= $stats['reservations_confirmees'] ?></span>
            </div>
            <div class="border-4 border-black p-4 font-black">
                Avis <span class="block text-2xl"><?= $stats['avis'] ?></span>
            </div>
        </section>

        <section class="border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] mb-12">

            <h3 class="text-3xl font-black italic mb-6">GESTION DES THÈMES</h3>

            <form method="POST" class="mb-10 grid grid-cols-1 md:grid-cols-4 gap-4">
                <?= csrf_field() ?>
                <input type="hidden" name="id_theme" value="<?= (int) ($editTheme->id_theme ?? 0) ?>">

                <input type="text" name="titre_theme" required
                       value="<?= htmlspecialchars($editTheme->titre_theme ?? '') ?>"
                       placeholder="Titre"
                       class="border-4 border-black p-3 font-black">

                <input type="text" name="description_theme"
                       value="<?= htmlspecialchars($editTheme->description_theme ?? '') ?>"
                       placeholder="Description"
                       class="border-4 border-black p-3 font-black">

                <label class="flex items-center gap-2 font-black">
                    <input type="checkbox" name="actif" <?= isset($editTheme) && $editTheme->actif ? 'checked' : '' ?>>
                    Actif
                </label>

                <button name="save_theme"
                        class="bg-black text-white border-4 border-black px-4 font-black hover:bg-white hover:text-black transition">
                    ENREGISTRER
                </button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($themes as $t): ?>
                    <div class="border-4 border-black p-4 flex justify-between items-center">
                        <span class="font-black italic"><?= htmlspecialchars($t['titre_theme']) ?></span>
                        <div class="flex gap-4 text-xs font-black">
                            <a href="?edit=<?= (int) $t['id_theme'] ?>" class="underline">MODIFIER</a>
                            <form method="POST" action="/admin" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="toggle_theme" value="<?= (int) $t['id_theme'] ?>">
                                <button type="submit"
                                   class="<?= $t['actif'] ? 'text-green-600' : 'text-red-600' ?> underline">
                                   <?= $t['actif'] ? 'DÉSACTIVER' : 'ACTIVER' ?>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </section>

        <section class="border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] mb-12">

            <h3 class="text-3xl font-black italic mb-6">GESTION DES CATÉGORIES</h3>

            <form method="POST" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                <?= csrf_field() ?>
                <input type="hidden" name="id_categorie" value="<?= (int) ($editCategorie['id'] ?? 0) ?>">

                <input type="text" name="nom" required
                       value="<?= htmlspecialchars($editCategorie['nom'] ?? '') ?>"
                       placeholder="Nom de la catégorie"
                       class="border-4 border-black p-3 font-black">

                <input type="text" name="description"
                       value="<?= htmlspecialchars($editCategorie['description'] ?? '') ?>"
                       placeholder="Description"
                       class="border-4 border-black p-3 font-black md:col-span-2">

                <button name="save_categorie"
                        class="bg-black text-white border-4 border-black px-4 font-black hover:bg-white hover:text-black transition">
                    <?= $editCategorie ? 'MODIFIER' : 'AJOUTER' ?>
                </button>
            </form>

            <?php if ($editCategorie): ?>
                <a href="/admin" class="inline-block text-xs font-black italic underline mb-4">ANNULER L'ÉDITION</a>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <?php foreach ($categories as $c): ?>
                    <div class="border-4 border-black p-4">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-black italic"><?= htmlspecialchars($c['nom']) ?></span>
                            <span class="text-[10px] font-bold opacity-60"><?= (int) $c['nb_vehicules'] ?> véhicule(s)</span>
                        </div>
                        <?php if ($c['description']): ?>
                            <p class="text-xs italic opacity-70 mb-3"><?= htmlspecialchars($c['description']) ?></p>
                        <?php endif; ?>
                        <div class="flex gap-4 text-xs font-black">
                            <a href="?edit_cat=<?= (int) $c['id'] ?>" class="underline">MODIFIER</a>
                            <form method="POST" action="/admin" class="inline"
                                  onsubmit="return confirm('Supprimer cette catégorie ?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="delete_categorie" value="<?= (int) $c['id'] ?>">
                                <button type="submit" class="underline text-red-600">SUPPRIMER</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <details>
                <summary class="bg-black text-white px-6 py-3 font-black text-xs border-4 border-black hover:bg-white hover:text-black transition cursor-pointer list-none inline-block">
                    + AJOUT EN MASSE (CITÉ | DESCRIPTION)
                </summary>
                <form method="POST" action="/admin" class="mt-4 border-4 border-black p-6 bg-gray-50 space-y-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="bulk_categories" value="1">
                    <p class="text-[10px] font-black italic">Une ligne par catégorie : NOM | DESCRIPTION</p>
                    <textarea name="bulk_data" rows="5" required
                              placeholder="SUV|Sport Utility Vehicle&#10;Citadine|Petite voiture urbaine"
                              class="w-full border-4 border-black p-3 font-mono text-xs outline-none focus:bg-yellow-100"></textarea>
                    <button type="submit" class="bg-black text-white px-8 py-3 font-black text-sm border-4 border-black hover:bg-white hover:text-black transition">INSÉRER</button>
                </form>
            </details>

        </section>

        <section class="border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] mb-12">

            <h3 class="text-3xl font-black italic mb-6">GESTION DES RÉSERVATIONS</h3>

            <div class="space-y-3">
                <?php if (empty($reservations)): ?>
                    <p class="font-black italic opacity-40">Aucune réservation.</p>
                <?php endif; ?>
                <?php foreach ($reservations as $r): ?>
                <div class="border-2 border-black p-4 bg-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <p class="font-black text-sm">
                            <?= htmlspecialchars($r['client_nom']) ?> → <?= htmlspecialchars($r['modele']) ?>
                            <span class="text-[10px] font-bold opacity-60"><?= htmlspecialchars($r['immatriculation']) ?></span>
                        </p>
                        <p class="text-xs font-bold italic opacity-70">
                            <?= date('d/m/Y', strtotime($r['date_debut'])) ?> → <?= date('d/m/Y', strtotime($r['date_fin'])) ?>
                            <?= $r['lieu_depart'] ? ' • ' . htmlspecialchars($r['lieu_depart']) : '' ?>
                            <?= $r['lieu_retour'] ? ' → ' . htmlspecialchars($r['lieu_retour']) : '' ?>
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php
                            $statut = $r['statut'] ?? 'en_attente';
                            $badge = ['en_attente' => 'bg-yellow-300', 'confirmee' => 'bg-green-300', 'annulee' => 'bg-red-300'][$statut] ?? 'bg-gray-200';
                        ?>
                        <span class="font-black italic text-xs px-2 py-1 border-2 border-black <?= $badge ?>"><?= htmlspecialchars($statut) ?></span>
                        <form method="POST" action="/vehicule/<?= (int) $r['id_vehicule'] ?>/reservation/<?= (int) $r['id'] ?>" class="inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="statut" value="<?= $statut === 'en_attente' ? 'confirmee' : 'en_attente' ?>">
                            <button type="submit" class="text-[10px] font-black italic border-2 border-black px-2 py-1 bg-white hover:bg-black hover:text-white transition-colors">
                                <?= $statut === 'en_attente' ? 'CONFIRMER' : 'EN ATTENTE' ?>
                            </button>
                        </form>
                        <?php if ($statut !== 'annulee'): ?>
                        <form method="POST" action="/vehicule/<?= (int) $r['id_vehicule'] ?>/reservation/<?= (int) $r['id'] ?>" class="inline"
                              onsubmit="return confirm('Annuler cette réservation ?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="statut" value="annulee">
                            <button type="submit" class="text-[10px] font-black italic border-2 border-black px-2 py-1 bg-white hover:bg-red-300 transition-colors">ANNULER</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </section>

    </main>
</div>

</body>
</html>
