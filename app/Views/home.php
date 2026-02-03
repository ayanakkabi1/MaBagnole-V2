<?php $title = 'MA BAGNOLE - Accueil'; ?>
<?php partial('head'); ?>
<body class="bg-white text-black min-h-screen flex flex-col">
<?php partial('site_header'); ?>


    <main class="flex-grow">
        <section class="max-w-7xl mx-auto px-6 py-20">
            <div class="border-l-8 border-black pl-8">
                <h2 class="text-7xl md:text-9xl font-black uppercase leading-none mb-6">DOMINEZ VOTRE<br>GARAGE.</h2>
                <p class="text-xl max-w-lg font-medium mb-8">La gestion automobile sans compromis. Simple, brut, efficace.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="/inscription" class="bg-black text-white px-10 py-4 font-black uppercase text-xl border-4 border-black hover:bg-white hover:text-black transition">Démarrer maintenant</a>
                    <a href="/blog" class="bg-white text-black px-10 py-4 font-black uppercase text-xl border-4 border-black hover:bg-black hover:text-white transition">Lire le blog</a>
                </div>
            </div>
        </section>
    </main>

    <?php partial('site_footer'); ?>
