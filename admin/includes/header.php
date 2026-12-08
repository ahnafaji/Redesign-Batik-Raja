<?php
session_start();
// Cek login
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>Admin Batikraja</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        body { font-family: 'Lato', sans-serif; background-color: #f3f4f6; }
        .font-playfair { font-family: '"Playfair Display"', serif; }
    </style>
</head>
<body class="flex bg-gray-100 min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-batik-brown text-white hidden md:block shadow-xl">
        <div class="p-6 border-b border-yellow-800">
            <h2 class="text-2xl font-playfair font-bold text-batik-gold">BatikRaja</h2>
            <p class="text-sm text-gray-300">Admin Panel</p>
        </div>
        <nav class="p-4 space-y-2">
            <a href="index.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-yellow-800 hover:text-batik-gold <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-yellow-800 text-batik-gold font-bold' : '' ?>">
                <i class="fas fa-home mr-2"></i> Dashboard
            </a>
            <a href="produk.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-yellow-800 hover:text-batik-gold <?= in_array(basename($_SERVER['PHP_SELF']), ['produk.php', 'tambah_produk.php', 'edit_produk.php']) ? 'bg-yellow-800 text-batik-gold font-bold' : '' ?>">
                <i class="fas fa-box mr-2"></i> Manajemen Produk
            </a>
            <a href="../index.php" target="_blank" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-yellow-800 hover:text-batik-gold">
                <i class="fas fa-external-link-alt mr-2"></i> Lihat Situs
            </a>
            <hr class="border-yellow-800 my-4">
            <a href="../logout.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-red-600 text-red-300 hover:text-white">
                <i class="fas fa-sign-out-alt mr-2"></i> Log Out
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- Top Header (Mobile view focus) -->
        <header class="bg-white shadow-sm border-b px-6 py-4 flex justify-between items-center z-10">
            <div class="flex items-center">
                <button class="md:hidden text-gray-500 hover:text-batik-brown focus:outline-none mr-4">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h1 class="text-xl font-semibold text-gray-800"><?= isset($page_title) ? $page_title : 'Dashboard' ?></h1>
            </div>
            <div class="flex items-center">
                <span class="text-gray-600 mr-2"><i class="fas fa-user-circle mr-1"></i> <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
                <a href="../logout.php" class="text-sm text-red-600 hover:text-red-800 md:hidden"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </header>

        <!-- Main Scrollable Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
