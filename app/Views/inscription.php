<?php $title = 'INSCRIPTION - MA BAGNOLE'; ?>
<?php partial('head'); ?>

<body class="bg-white text-black min-h-screen flex flex-col font-sans">

    <header class="border-b-4 border-black p-6 flex justify-between items-center bg-black text-white">
        <a href="/" class="text-2xl font-black italic tracking-tighter">MA BAGNOLE.</a>
        <span class="text-[10px] font-bold uppercase tracking-tighter invisible md:visible italic">Rejoignez la communauté</span>
    </header>

    <main class="flex-grow flex items-center justify-center p-4 py-12">
        <div class="w-full max-w-lg border-4 border-black p-8 md:p-12 shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] bg-white">
            <h2 class="text-4xl font-black uppercase mb-2 italic text-center">REJOINDRE</h2>
            <div class="w-16 h-2 bg-black mx-auto mb-8"></div>
            
            <?php if ($erreur): ?>
                <div class="border-4 border-red-600 bg-red-100 p-3 mb-4 text-red-700 font-black text-sm">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>
            <?php if ($succes): ?>
                <div class="border-4 border-green-600 bg-green-100 p-3 mb-4 text-green-700 font-black text-sm">
                    <?= htmlspecialchars($succes) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-5">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block uppercase font-black text-[10px] mb-1 italic underline">Nom Complet</label>
                        <input type="text" name="nom" placeholder="Jean Dupont" required 
                               class="w-full border-4 border-black p-3 font-bold focus:bg-black focus:text-white outline-none transition">
                    </div>
                    <div>
                        <label class="block uppercase font-black text-[10px] mb-1 italic underline">Email</label>
                        <input type="email" name="email" placeholder="votre@email.com" required 
                               class="w-full border-4 border-black p-3 font-bold focus:bg-black focus:text-white outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block uppercase font-black text-[10px] mb-1 italic underline">Mot de passe</label>
                    <input type="password" name="password" placeholder="Choisir un mot de passe" required 
                           class="w-full border-4 border-black p-3 font-bold focus:bg-black focus:text-white outline-none transition">
                </div>

                <div class="flex items-start gap-3 py-2">
                    <input type="checkbox" required class="mt-1 w-5 h-5 border-4 border-black accent-black cursor-pointer">
                    <label class="text-[10px] font-bold uppercase leading-tight">
                        J'accepte de confier les données de mes véhicules à <span class="underline italic font-black">MaBagnole</span> conformément aux règles du garage.
                    </label>
                </div>

                <button type="submit" class="w-full bg-black text-white font-black py-4 uppercase text-lg border-4 border-black hover:bg-white hover:text-black transition shadow-[6px_6px_0px_0px_rgba(0,0,0,0.3)]">
                    CRÉER MON COMPTE
                </button>
            </form>

            <div class="mt-8 text-center border-t-4 border-black pt-6">
                <p class="text-xs font-bold uppercase mb-2">Déjà membre ?</p>
                <a href="/connexion" class="inline-block border-2 border-black px-4 py-2 font-black uppercase text-sm hover:bg-black hover:text-white transition">
                    Se connecter
                </a>
            </div>
        </div>
    </main>

    <footer class="p-8 bg-black text-white text-center">
        <p class="text-[10px] font-bold uppercase tracking-[0.3em]">Minimalist Car Management &copy; 2026</p>
    </footer>

</body>
</html>