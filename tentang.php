<?php
$page_title = 'Tentang Kami';
include 'includes/header.php';
?>

<!-- Header Banner -->
<div class="bg-batik-brown text-batik-cream py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <img src="https://i.pinimg.com/1200x/c4/7c/86/c47c86ad03fca0f82cc3f9ed18dccbea.jpg" alt="Batik Background" class="w-full h-full object-cover">
    </div>
    <div class="container mx-auto px-4 text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-playfair font-bold text-batik-gold mb-4">Tentang BatikRaja</h1>
        <p class="max-w-2xl mx-auto text-lg">Melestarikan mahakarya warisan budaya Indonesia dengan kualitas dan dedikasi.</p>
    </div>
</div>

<div class="bg-white py-16">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2">
                <img src="https://i.pinimg.com/1200x/90/c7/6c/90c76ca0943c453fd04e1aacb7dfe0b8.jpg" alt="Pengrajin Batik" class="rounded-lg shadow-xl w-full">
            </div>
            <div class="md:w-1/2">
                <h2 class="text-3xl font-playfair font-bold text-batik-brown mb-6">Profil Batik Tulis Benang Raja</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Batikraja berawal dari sebuah inisiatif kecil untuk membantu para pengrajin batik lokal di berbagai pelosok Nusantara dalam memasarkan karya seni mereka. Kami percaya bahwa setiap motif batik bukan sekadar pola yang indah, melainkan rekaman jejak sejarah, filosofi, dan doa dari pembuatnya.
                </p>
                <p class="text-gray-700 leading-relaxed mb-6">
                    Sebagai sebuah UMKM, misi kami adalah menjembatani jarak antara tradisi kuno dengan gaya hidup modern. Kami mengkurasi secara khusus batik tulis dan cap langsung dari pengrajin, memastikan keaslian proses, dan memegang teguh prinsip <em>fair trade</em> (perdagangan yang adil).
                </p>
                <div class="bg-batik-cream p-6 rounded border-l-4 border-batik-gold">
                    <p class="font-playfair text-lg italic text-batik-brown">"Mengenakan batik adalah mengenakan identitas bangsa. Bersama Batikraja, mari kita lestarikan kebanggaan ini."</p>
                </div>
            </div>
        </div>

        <!-- Visi Misi -->
        <div class="mt-20 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white border border-gray-200 p-8 rounded-lg shadow-sm hover:shadow-md transition text-center">
                <div class="w-16 h-16 bg-batik-gold text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h3 class="text-2xl font-playfair font-bold text-batik-brown mb-4">Visi Kami</h3>
                <p class="text-gray-600">Menjadi pusat pelestarian dan perdagangan batik Nusantara yang terpercaya, serta berkontribusi pada kesejahteraan para seniman batik lokal di Indonesia.</p>
            </div>
            <div class="bg-white border border-gray-200 p-8 rounded-lg shadow-sm hover:shadow-md transition text-center">
                <div class="w-16 h-16 bg-batik-brown text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <h3 class="text-2xl font-playfair font-bold text-batik-brown mb-4">Misi Kami</h3>
                <ul class="text-gray-600 text-left list-disc list-inside space-y-2">
                    <li>Menyediakan koleksi batik autentik dengan kualitas terbaik.</li>
                    <li>Mendukung pemberdayaan ekonomi pengrajin batik daerah.</li>
                    <li>Memberikan edukasi tentang nilai historis dari setiap motif batik.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
