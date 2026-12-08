<?php
$page_title = 'Hubungi Kami';
include 'includes/header.php';
?>

<div class="bg-batik-brown text-batik-cream py-12">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl font-playfair font-bold text-batik-gold mb-4">Hubungi Kami</h1>
        <p class="max-w-2xl mx-auto">Kami siap melayani dan menjawab pertanyaan Anda seputar koleksi batik kami.</p>
    </div>
</div>

<div class="bg-white py-16">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="flex flex-col md:flex-row gap-12 bg-batik-cream rounded-lg overflow-hidden shadow-lg border border-yellow-800 border-opacity-20">
            
            <!-- Contact Info -->
            <div class="md:w-1/3 bg-batik-brown text-batik-cream p-8">
                <h3 class="text-2xl font-playfair font-bold text-batik-gold mb-6">Informasi Kontak</h3>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-batik-gold mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <div>
                            <h4 class="font-bold text-batik-gold">Alamat</h4>
                            <p class="text-sm mt-1 text-gray-300">Jl. Malioboro No. 123,<br>Kota Yogyakarta,<br>Daerah Istimewa Yogyakarta 55271</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-batik-gold mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <div>
                            <h4 class="font-bold text-batik-gold">Telepon / WhatsApp</h4>
                            <p class="text-sm mt-1 text-gray-300">+62 813 3554 3925</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-batik-gold mr-4 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <div>
                            <h4 class="font-bold text-batik-gold">Email</h4>
                            <p class="text-sm mt-1 text-gray-300">info@batikraja.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Google Maps / Formulir Palsu -->
            <div class="md:w-2/3 p-8 flex items-center justify-center bg-gray-200 min-h-[300px]">
                 <!-- Placeholder untuk Peta karena kita tidak menggunakan API Maps sungguhan di sini -->
                 <div class="text-center w-full h-full bg-white p-4 rounded flex flex-col items-center justify-center text-gray-500 shadow-inner">
                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    <p>Peta Lokasi Batikraja</p>
                    <p class="text-xs mt-2">Jl. Malioboro No. 123, Yogyakarta</p>
                 </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
