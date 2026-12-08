<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>Batikraja</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        batik: {
                            brown: '#8B4513',
                            cream: '#F5F0E8',
                            gold: '#C9A84C'
                        }
                    },
                    fontFamily: {
                        playfair: ['"Playfair Display"', 'serif'],
                        lato: ['Lato', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Lato', sans-serif;
            background-color: #F5F0E8; /* batik.cream */
        }
        h1, h2, h3, h4, h5, h6, .font-playfair {
            font-family: '"Playfair Display"', serif;
        }
        .btn-primary {
            background-color: #8B4513;
            color: #F5F0E8;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #C9A84C;
            color: #8B4513;
        }
    </style>
</head>
<body class="text-gray-800 flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="bg-batik-brown text-batik-cream shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-playfair font-bold text-batik-gold">BatikRaja</a>
            
            <!-- Mobile menu button -->
            <button id="mobile-menu-btn" class="md:hidden text-batik-cream hover:text-batik-gold focus:outline-none">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <!-- Desktop Menu -->
            <ul class="hidden md:flex space-x-6 items-center">
                <li><a href="index.php" class="hover:text-batik-gold transition">Home</a></li>
                <li><a href="tentang.php" class="hover:text-batik-gold transition">Tentang Kami</a></li>
                <li><a href="koleksi.php" class="hover:text-batik-gold transition">Koleksi Batik</a></li>
                <li><a href="kontak.php" class="hover:text-batik-gold transition">Hubungi Kami</a></li>
                <?php if(isset($_SESSION['admin_id'])): ?>
                    <li><a href="admin/index.php" class="bg-batik-gold text-batik-brown px-4 py-2 rounded font-bold hover:bg-yellow-600 transition">Dashboard Admin</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="bg-batik-gold text-batik-brown px-4 py-2 rounded font-bold hover:bg-yellow-600 transition">Log In</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="hidden md:hidden bg-batik-brown border-t border-yellow-800">
            <ul class="flex flex-col px-4 pt-2 pb-4 space-y-2">
                <li><a href="index.php" class="block py-2 hover:text-batik-gold">Home</a></li>
                <li><a href="tentang.php" class="block py-2 hover:text-batik-gold">Tentang Kami</a></li>
                <li><a href="koleksi.php" class="block py-2 hover:text-batik-gold">Koleksi Batik</a></li>
                <li><a href="kontak.php" class="block py-2 hover:text-batik-gold">Hubungi Kami</a></li>
                <?php if(isset($_SESSION['admin_id'])): ?>
                    <li><a href="admin/index.php" class="block py-2 text-batik-gold font-bold">Dashboard Admin</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="block py-2 text-batik-gold font-bold">Log In</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="flex-grow">
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        });
    </script>
