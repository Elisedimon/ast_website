<x-guest-layout>

    <!-- BODY GLOBAL -->
    <body class="font-sans antialiased bg-white">

    <!-- ==============================
         HEADER FIXE
    =============================== -->
    <!-- Header : hauteur fixe 96px -->
    <header class="fixed top-0 w-full z-50 bg-white shadow-lg h-24">
        <div class="max-w-7xl mx-auto px-6 h-full flex items-center justify-between">
            <!-- LOGO + NOM -->
            <a href="/" class="flex items-center gap-3 group">
                <img src="/images/ALL SOLUTION TECH.png" alt="Logo ALL SOLUTION TECH" class="h-12">
                <span class="text-2xl font-black text-blue-800 group-hover:text-blue-600 transition">
                    ALL SOLUTION TECH
                </span>
            </a>

            <!-- MENU -->
            <nav class="hidden md:flex space-x-8 text-lg font-medium">
                <a href="#about" class="hover:text-blue-600 transition">À Propos</a>
                <a href="#services" class="hover:text-blue-600 transition">Services</a>
                <a href="#contact" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-lg font-bold">Contact</a>
            </nav>
        </div>
    </header>

    <!-- OFFSET POUR HEADER FIXE -->
    <main class="pt-24">

        <!-- ==============================
             HERO
        =============================== -->
        <section class="relative h-[90vh] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center scale-110" style="background-image: url('/images/banner-corporate.jpg');"></div>
            <div class="absolute inset-0 bg-blue-900/85 backdrop-blur-sm"></div>
            <div class="relative text-center px-6 max-w-5xl mx-auto z-20">
                <h1 class="text-5xl md:text-7xl font-extrabold text-white drop-shadow-2xl">
                    ALL SOLUTION TECH
                </h1>
                <p class="mt-6 text-xl md:text-2xl text-blue-200 max-w-3xl mx-auto">
                    <marquee behavior="scroll" direction="left" scrollamount="5" loop="infinite">
                        Nous créons, développons et accompagnons vos projets numériques avec excellence.
                    </marquee>
                </p>

                <div class="mt-12 flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#services" class="px-10 py-4 bg-white text-blue-800 font-bold rounded-full shadow-lg hover:bg-blue-50 transition transform hover:scale-105">
                        Découvrir nos services
                    </a>
                    <a href="#contact" class="px-10 py-4 border-2 border-white text-white font-bold rounded-full hover:bg-white hover:text-blue-800 transition transform hover:scale-105">
                        Nous contacter
                    </a>
                </div>
            </div>
        </section>

        <!-- ==============================
             À PROPOS
        =============================== -->
        <section id="about" class="py-32 bg-blue-50">
            <div class="max-w-7xl mx-auto text-center px-6">
                <h2 class="text-4xl md:text-5xl font-extrabold text-blue-800 mb-6">
                    Pourquoi choisir <span class="text-blue-600">ALL SOLUTION TECH</span> ?
                </h2>
                <p class="text-xl md:text-2xl text-gray-700 max-w-4xl mx-auto mb-16">
                    Nous transformons vos idées en solutions numériques concrètes.
                </p>

                <div class="grid md:grid-cols-3 gap-12">
                    @php $card = "bg-white p-12 shadow-xl rounded-xl border-b-4 border-blue-500 hover:border-blue-700 transform hover:-translate-y-2 transition" @endphp

                    <div class="{{ $card }}">
                        <i class="fa-solid fa-rocket text-blue-600 text-7xl mb-8"></i>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Innovation</h3>
                        <p class="text-gray-600">Solutions modernes et performantes.</p>
                    </div>

                    <div class="{{ $card }}">
                        <i class="fa-solid fa-users text-blue-600 text-7xl mb-8"></i>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Expertise</h3>
                        <p class="text-gray-600">Accompagnement sur mesure.</p>
                    </div>

                    <div class="{{ $card }}">
                        <i class="fa-solid fa-handshake text-blue-600 text-7xl mb-8"></i>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Fiabilité</h3>
                        <p class="text-gray-600">Une collaboration de confiance.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==============================
             SERVICES
        =============================== -->
        <section id="services" class="py-32 bg-white">
            <div class="max-w-7xl mx-auto text-center px-6">
                <h2 class="text-4xl md:text-5xl font-extrabold text-blue-800 mb-6">Nos Services</h2>
                <p class="text-xl text-gray-500 mb-16">
                    Des solutions complètes pour votre réussite numérique.
                </p>

                <div class="grid md:grid-cols-3 gap-12">
                    @php $serv = "bg-blue-50 p-12 shadow-xl rounded-xl border-l-4 border-blue-500 hover:border-blue-700 transition transform hover:-translate-y-2" @endphp

                    <div class="{{ $serv }}">
                        <i class="fa-solid fa-laptop-code text-blue-600 text-7xl mb-8"></i>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Création de sites web</h3>
                        <p class="text-gray-600">Sites modernes et performants.</p>
                    </div>

                    <div class="{{ $serv }}">
                        <i class="fa-solid fa-chalkboard-user text-blue-600 text-7xl mb-8"></i>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Formations en informatique</h3>
                        <p class="text-gray-600">Apprentissage 100% pratique.</p>
                    </div>

                    <div class="{{ $serv }}">
                        <i class="fa-solid fa-screwdriver-wrench text-blue-600 text-7xl mb-8"></i>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Maintenance & Assistance</h3>
                        <p class="text-gray-600">Support rapide et fiable.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==============================
             CONTACT
        =============================== -->
    <section id="contact" class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- Titre -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-blue-800" data-aos="fade-down">
                    Contactez-nous
                </h2>

                @if(session('success'))
                    <p class="text-green-600 text-center font-semibold mb-4">
                        {{ session('success') }}
                    </p>
                @endif

                
                <p class="text-gray-600 text-lg mt-4" data-aos="fade-up">
                    Une idée, un projet ou une question ? Parlez-nous de votre besoin.
                </p>
            </div>

            <!-- Contenu -->
            <div class="grid md:grid-cols-2 gap-16 items-center">
                
                <!-- Formulaire -->
                <form action="{{ route('send.contact') }}" method="POST" class="space-y-4 bg-white p-8 rounded-xl shadow-lg">
                 @csrf
                    <div>
                        <label class="text-gray-700 font-medium">Nom complet</label>
                        <input type="text" name="name" required
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-gray-700 font-medium">Adresse email</label>
                        <input type="email" name="email" required
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-gray-700 font-medium">Message</label>
                        <textarea name="message" rows="6" required
                            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <button
                        class="w-full py-3 bg-blue-700 hover:bg-blue-800 text-red font-semibold rounded-lg shadow-md transition transform hover:scale-[1.03]">
                        Envoyer le message
                    </button>
                </form>

                <!-- Informations -->
                <div class="space-y-8" data-aos="fade-left">
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Nous répondons dans un délai très court.  
                        Votre satisfaction est notre priorité.
                    </p>

                    <div class="flex items-center gap-4">
                        <span class="text-3xl">📍</span>
                        <p class="text-gray-800 text-lg">Cotonou, Bénin</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-3xl">📞</span>
                        <p class="text-gray-800 text-lg font-semibold">+229 00 00 00 00</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-3xl">✉️</span>
                        <p class="text-gray-800 text-lg font-semibold">contact@allsolutiontech.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    </main>

    <!-- ==============================
         FOOTER CORRIGÉ & PRO
    =============================== -->
    <footer class="bg-blue-950 text-blue-200 py-7">
        <div class="max-w-7xl mx-auto px-6 text-center space-y-6">
            <h3 class="text-2xl font-bold text-white">ALL SOLUTION TECH</h3>

            <div class="flex justify-center gap-6 text-2xl mt-4">
                <a href="#" class="hover:text-white transition"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fa-brands fa-whatsapp"></i></a>
            </div>

            <p class="text-sm mt-6">© {{ date('Y') }} ALL SOLUTION TECH — Tous droits réservés.</p>
    
            
        </div>
    </footer>

    </body>
        <script>
    // Ajuste dynamiquement le padding-top du main selon la hauteur réelle du header
    function adjustMainPadding() {
        const header = document.querySelector('header');
        const main = document.querySelector('main');
        if (!header || !main) return;
        const headerHeight = header.offsetHeight;
        // Ajouter 8px de marge de sécurité
        main.style.paddingTop = (headerHeight + 8) + 'px';
    }

    window.addEventListener('DOMContentLoaded', adjustMainPadding);
    window.addEventListener('resize', adjustMainPadding);
    </script>

</x-guest-layout>
