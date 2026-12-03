<header class="border-b-4 border-black p-6 bg-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <a href="/" class="text-3xl font-black italic tracking-tighter uppercase">MB. Garage</a>
        <nav class="hidden md:flex space-x-6 font-black uppercase text-xs italic">
            <a href="/" class="hover:underline">Accueil</a>
            <a href="/blog" class="hover:underline">Blog</a>
            <a href="/vehicules" class="hover:underline">Véhicules</a>
            <?php if (isset($_SESSION['client_id'])): ?>
                <a href="/dashboard" class="hover:underline">Dashboard</a>
                <a href="/logout" class="text-red-600">Quitter</a>
            <?php else: ?>
                <a href="/connexion" class="hover:underline">Connexion</a>
                <a href="/inscription" class="bg-black text-white px-4 py-2 border-2 border-black hover:bg-white hover:text-black transition">S'inscrire</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
