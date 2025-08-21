<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 font-sans">

    <!-- Header -->
    <header class="fixed w-full bg-white shadow-md z-50">
        <div class="container mx-auto flex justify-between items-center px-6 py-4">
            <h1 class="text-2xl font-bold text-gray-800">Xcell Alpa Rizky</h1>
            <nav class="flex space-x-8">
                <a href="#about" class="relative group text-gray-600 hover:text-black">
                    Tentang
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-yellow-400 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="#projects" class="relative group text-gray-600 hover:text-black">
                    Projek
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-yellow-400 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="#skills" class="relative group text-gray-600 hover:text-black">
                    skills
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-yellow-400 transition-all duration-300 group-hover:w-full"></span>
                </a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="hero" class="relative min-h-screen flex items-center justify-center text-white bg-gray-900">
        <div class="absolute inset-0 z-0 opacity-40">
            <img src="{{ asset('img/white.jpg') }}" alt="Background" class="w-full h-full object-cover">
        </div>
        <div class="z-10 text-center px-6 animate-fade-in">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-4">Selamat Datang</h1>
            <p class="text-xl md:text-2xl">Seorang <span class="font-bold text-yellow-400">Pengembang Web</span></p>
            <a href="#about" class="mt-8 inline-block px-8 py-3 bg-yellow-400 text-gray-900 rounded-full font-semibold hover:bg-yellow-500 transition-all">Lihat Portofolio</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-900 text-center">
        <img src="{{ asset('img/profila.jpg') }}" alt="Foto Profil" class="w-40 h-40 rounded-full mx-auto mb-6 shadow-lg border-4 border-yellow-400">
        <h2 class="text-3xl font-bold text-white mb-4">Tentang Saya</h2>
        <p class="max-w-2xl mx-auto text-white">
            Saya Xcell Alpa Rizky, seorang junior web developer saya seorang murid dari SMK INFKOM bogor dengan jurusan RPL,Hobi saya adalah mendengarkan music,bermain game,dan mempelajari bahasa pemrograman
        </p>
         <div class="flex justify-center mt-8 space-x-6">
            <a href="https://wa.me/082170297787" class="hover:scale-110 transform transition"><img src="{{ asset('img/whatsapp1.png') }}" class="w-8"></a>
            <a href="https://www.instagram.com/xcellpa6" class="hover:scale-110 transform transition"><img src="{{ asset('img/instagram1.png') }}" class="w-8"></a>
            <a href="https://github.com/Hasoo-Loki" class="hover:scale-110 transform transition"><img src="{{ asset('img/github2.png') }}" class="w-8"></a>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 bg-gray-900">
        <div class="container mx-auto text-white text-center">
            <h2 class="text-3xl font-bold mb-10">Projek</h2>
           
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <a href="http://localhost/ukk_perpus/index.php" class="bg-white rounded-lg shadow-lg overflow-hidden hover:scale-105 transform transition duration-300">
                    <img src="{{ asset('img/perpustakaan.png') }}" alt="Project 1" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Website Perpustakaan</h3>
                        <p class="text-gray-600">Sistem perpustakaan digital dengan login, daftar buku, dan fitur peminjaman.</p>
                    </div>
                </a>

                
                <a href="http://localhost/tiket_login_register_system/index.html" class="bg-white rounded-lg shadow-lg overflow-hidden hover:scale-105 transform transition duration-300">
                    <img src="{{ asset('img/kereta.png') }}" alt="Project 2" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">RailTix</h3>
                        <p class="text-gray-600">Aplikasi pemesanan tiket kereta modern dengan integrasi database.</p>
                    </div>
                </a>


                <a href="http://localhost/company/index.html" class="bg-white rounded-lg shadow-lg overflow-hidden hover:scale-105 transform transition duration-300">
                    <img src="{{ asset('img/bird_2.jpg') }}" alt="Project 3" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Company Profile</h3>
                        <p class="text-gray-600">website tentang profile club burung .</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
<section id="skills" class="py-20 bg-gray-900 text-white text-center">
    <h2 class="text-3xl font-bold mb-10">Keahlian</h2>
    
    <div class="max-w-4xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-2 text-cyan-400">Web Development</h3>
            <p class="text-gray-300 text-sm">HTML, CSS, JavaScript, Tailwind CSS</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-2 text-cyan-400">UI/UX Design</h3>
            <p class="text-gray-300 text-sm">Figma, Wireframing</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-2 text-cyan-400">Database Management</h3>
            <p class="text-gray-300 text-sm">MySQL</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-2 text-cyan-400">Backend Development</h3>
            <p class="text-gray-300 text-sm">Node.js, PHP, Laravel</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-2 text-cyan-400">Graphic Design</h3>
            <p class="text-gray-300 text-sm">Photoshop, Illustrator</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-2 text-cyan-400">Problem Solving</h3>
            <p class="text-gray-300 text-sm">Logical Thinking, Debugging</p>
        </div>
    </div>
</section>


    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4">
        &copy; 2025 Xcell Alpa Rizky. All rights reserved.
    </footer>

</body>
</html>
