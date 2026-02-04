<?php $title = 'DÉTAILS - ' . $v['modele']; ?>
<?php partial('head'); ?>
<body class="bg-white text-black min-h-screen flex flex-col font-sans uppercase">
<?php partial('site_header'); ?>


    <main class="flex-grow max-w-7xl mx-auto w-full px-6 py-12">

        <a href="/vehicules" class="text-sm font-black italic underline decoration-2 mb-6 inline-block">← RETOUR À LA FLOTTE</a>

        <div class="mb-12 border-l-8 border-black pl-6">
            <span class="text-xs font-black bg-black text-white px-2 py-1 italic">#<?= htmlspecialchars($v['categorie_nom']) ?></span>
            <h2 class="text-6xl md:text-8xl font-black leading-none mt-2"><?= htmlspecialchars($v['modele']) ?></h2>
            <p class="text-2xl font-mono mt-4 italic opacity-70">MATRICULE : <?= htmlspecialchars($v['immatriculation']) ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="border-4 border-black p-6 bg-black text-white">
                <p class="text-[10px] font-black italic mb-2">Prix / jour</p>
                <p class="text-4xl font-black"><?= number_format((float) $v['prix_jour'], 0) ?></p>
                <p class="text-xs font-bold">DH</p>
            </div>
            <div class="border-4 border-black p-6">
                <p class="text-[10px] font-black italic mb-2">Catégorie</p>
                <p class="text-4xl font-black italic underline decoration-4"><?= htmlspecialchars($v['categorie_nom']) ?></p>
                <p class="text-xs font-bold">TYPE</p>
            </div>
            <div class="border-4 border-black p-6">
                <p class="text-[10px] font-black italic mb-2">Disponibilité</p>
                <p class="text-4xl font-black italic"><?= $v['disponible'] ? 'OUI' : 'NON' ?></p>
                <p class="text-xs font-bold">STATUT</p>
            </div>
            <div class="border-4 border-black p-6">
                <p class="text-[10px] font-black italic mb-2">Réservations</p>
                <p class="text-4xl font-black italic"><?= count($reservations) ?></p>
                <p class="text-xs font-bold">TOTAL</p>
            </div>
        </div>

        <?php if (!empty($erreurs)): ?>
            <div class="border-4 border-red-600 bg-red-100 p-4 mb-8 text-red-700 font-black text-sm">
                <?php foreach ($erreurs as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if ($succes): ?>
            <div class="border-4 border-green-600 bg-green-100 p-4 mb-8 text-green-700 font-black text-sm">
                Réservation enregistrée ! Statut : en_attente.
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <section>
                <h3 class="text-2xl font-black mb-6 border-b-4 border-black inline-block italic">RÉSERVATIONS</h3>
                <div class="space-y-4">
                    <?php if (empty($reservations)): ?>
                        <div class="border-2 border-black border-dashed p-8 text-center">
                            <p class="font-black italic opacity-40">Aucune réservation pour ce véhicule.</p>
                        </div>
                    <?php endif; ?>
                    <?php foreach ($reservations as $r): ?>
                    <div class="border-2 border-black p-4 flex justify-between items-center bg-gray-50">
                        <div>
                            <p class="font-black text-sm"><?= htmlspecialchars($r['client_nom']) ?></p>
                            <p class="text-[10px] font-bold italic opacity-60">
                                <?= date('d/m/Y', strtotime($r['date_debut'])) ?> → <?= date('d/m/Y', strtotime($r['date_fin'])) ?>
                                <?= $r['lieu_depart'] ? ' • ' . htmlspecialchars($r['lieu_depart']) : '' ?>
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <?php
                                $statut = $r['statut'] ?? 'en_attente';
                                $badge = ['en_attente' => 'bg-yellow-300', 'confirmee' => 'bg-green-300', 'annulee' => 'bg-red-300'][$statut] ?? 'bg-gray-200';
                            ?>
                            <span class="font-black italic text-xs px-2 py-1 border-2 border-black <?= $badge ?>"><?= htmlspecialchars($statut) ?></span>
                            <?php if (!empty($isOwner) && $statut !== 'annulee'): ?>
                            <form method="post" action="/vehicule/<?= (int) $v['id'] ?>/reservation/<?= (int) $r['id'] ?>" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="statut" value="<?= $statut === 'en_attente' ? 'confirmee' : 'en_attente' ?>">
                                <button type="submit" class="text-[10px] font-black italic border-2 border-black px-2 py-1 bg-white hover:bg-black hover:text-white transition-colors">
                                    <?= $statut === 'en_attente' ? 'CONFIRMER' : 'EN ATTENTE' ?>
                                </button>
                            </form>
                            <form method="post" action="/vehicule/<?= (int) $v['id'] ?>/reservation/<?= (int) $r['id'] ?>" class="inline"
                                  onsubmit="return confirm('Annuler cette réservation ?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="statut" value="annulee">
                                <button type="submit" class="text-[10px] font-black italic border-2 border-black px-2 py-1 bg-white hover:bg-red-300 transition-colors">
                                    ANNULER
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section>
                <h3 class="text-2xl font-black mb-6 border-b-4 border-black inline-block italic">FICHE TECHNIQUE</h3>
                <div class="border-4 border-black p-8 space-y-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)]">
                    <div class="flex justify-between items-end border-b-2 border-black pb-4">
                        <div>
                            <p class="text-[10px] font-black italic">Catégorie</p>
                            <p class="text-2xl font-black"><?= htmlspecialchars($v['categorie_nom']) ?></p>
                        </div>
                        <span class="text-[10px] font-black bg-black text-white px-2 py-1">ID #<?= (int) $v['id'] ?></span>
                    </div>
                    <div class="flex justify-between items-end border-b-2 border-black pb-4">
                        <div>
                            <p class="text-[10px] font-black italic">Description</p>
                            <p class="text-lg font-bold italic"><?= htmlspecialchars($v['cat_desc'] ?? '—') ?></p>
                        </div>
                    </div>
                    <div class="flex justify-between items-end border-b-2 border-black pb-4">
                        <div>
                            <p class="text-[10px] font-black italic">Immatriculation</p>
                            <p class="text-2xl font-black font-mono"><?= htmlspecialchars($v['immatriculation']) ?></p>
                        </div>
                    </div>
                    <div class="pt-4 text-center">
                        <a href="/vehicules" class="inline-block bg-black text-white px-10 py-4 font-black text-sm tracking-widest hover:bg-white hover:text-black border-4 border-black transition">
                            RETOUR À LA FLOTTE
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <section class="mt-12 border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)]">
            <div class="flex justify-between items-end mb-6">
                <h3 class="text-2xl font-black border-b-4 border-black inline-block italic">AVIS</h3>
                <?php if ($moyenneAvis !== null): ?>
                    <p class="font-black text-xl">★ <?= $moyenneAvis ?>/5 <span class="text-xs italic opacity-60">(<?= count($avis) ?> avis)</span></p>
                <?php endif; ?>
            </div>

            <?php if (($avisMessage ?? '') === 'ok'): ?>
                <div class="border-4 border-green-600 bg-green-100 p-3 mb-6 text-green-700 font-black text-sm">Votre avis a été enregistré.</div>
            <?php elseif (($avisMessage ?? '') === 'non_autorise'): ?>
                <div class="border-4 border-red-600 bg-red-100 p-3 mb-6 text-red-700 font-black text-sm">Vous devez avoir réservé ce véhicule pour laisser un avis.</div>
            <?php endif; ?>

            <div class="space-y-4 mb-8">
                <?php if (empty($avis)): ?>
                    <p class="font-black italic opacity-40">Aucun avis pour ce véhicule.</p>
                <?php endif; ?>
                <?php foreach ($avis as $a): ?>
                <div class="border-2 border-black p-4 bg-gray-50">
                    <div class="flex justify-between items-center mb-2">
                        <p class="font-black text-sm"><?= htmlspecialchars($a['client_nom']) ?> — <span class="text-yellow-500"><?= str_repeat('★', (int) $a['note']) ?><?= str_repeat('☆', 5 - (int) $a['note']) ?></span></p>
                        <p class="text-[10px] font-bold italic opacity-60"><?= date('d/m/Y', strtotime($a['date_avis'])) ?></p>
                    </div>
                    <?php if ($a['commentaire']): ?>
                        <p class="text-sm font-bold italic"><?= nl2br(htmlspecialchars($a['commentaire'])) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (!$isLoggedIn): ?>
                <p class="font-bold italic mb-4">Connectez-vous et réservez ce véhicule pour laisser un avis.</p>
                <a href="/connexion" class="inline-block bg-black text-white px-8 py-3 font-black text-sm border-4 border-black hover:bg-white hover:text-black transition">SE CONNECTER</a>
            <?php elseif (!$peutNoter): ?>
                <p class="font-black italic opacity-50">Réservez ce véhicule pour pouvoir laisser un avis.</p>
            <?php else: ?>
            <form method="POST" action="/vehicule/<?= (int) $v['id'] ?>/avis" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-[10px] font-black italic mb-1">VOTRE NOTE</label>
                    <select name="note" required class="w-full border-4 border-black p-3 font-black text-sm bg-white">
                        <option value="">-- NOTE --</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>" <?= $monAvis && (int) $monAvis['note'] === $i ? 'selected' : '' ?>><?= $i ?>/5</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black italic mb-1">COMMENTAIRE</label>
                    <input type="text" name="commentaire" placeholder="Votre expérience..."
                           value="<?= htmlspecialchars($monAvis['commentaire'] ?? '') ?>"
                           class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-100">
                </div>
                <button type="submit" class="md:col-span-3 bg-black text-white py-4 font-black uppercase border-4 border-black hover:bg-white hover:text-black transition">
                    <?= $monAvis ? 'METTRE À JOUR MON AVIS' : 'PUBLIER MON AVIS' ?>
                </button>
            </form>
            <?php endif; ?>
        </section>

        <section class="mt-12 border-4 border-black p-8 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)]">
            <h3 class="text-2xl font-black mb-6 border-b-4 border-black inline-block italic">RÉSERVER CE VÉHICULE</h3>
            <?php if (!$isLoggedIn): ?>
                <p class="font-bold italic mb-4">Vous devez être connecté pour réserver.</p>
                <a href="/connexion" class="inline-block bg-black text-white px-8 py-3 font-black text-sm border-4 border-black hover:bg-white hover:text-black transition">SE CONNECTER</a>
            <?php elseif (!$v['disponible']): ?>
                <p class="font-black italic text-red-600">Ce véhicule est indisponible à la réservation.</p>
            <?php else: ?>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?= csrf_field() ?>
                <input type="hidden" name="reserver" value="1">
                <div>
                    <label class="block text-[10px] font-black italic mb-1">DATE DÉBUT</label>
                    <input type="date" name="date_debut" required min="<?= date('Y-m-d') ?>"
                           class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-300">
                </div>
                <div>
                    <label class="block text-[10px] font-black italic mb-1">DATE FIN</label>
                    <input type="date" name="date_fin" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                           class="w-full border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-300">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="lieu_depart" placeholder="LIEU DÉPART"
                           class="border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-300">
                    <input type="text" name="lieu_retour" placeholder="LIEU RETOUR"
                           class="border-4 border-black p-3 font-black text-sm outline-none focus:bg-yellow-300">
                </div>
                <button type="submit" class="md:col-span-3 bg-black text-white py-4 font-black uppercase text-lg border-4 border-black hover:bg-white hover:text-black transition">
                    CONFIRMER LA RÉSERVATION
                </button>
            </form>
            <?php endif; ?>
        </section>
    </main>

    <?php partial('site_footer'); ?>
