<x-guest-layout>
    <div class="container mx-auto px-4 pb-20">
        
        <!-- HOME SECTION -->
        <section id="home" class="min-h-[80vh] flex flex-col justify-center items-center text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 drop-shadow-lg">
                Sistem Manajemen Warga
            </h1>
            <p class="text-xl md:text-2xl text-blue-100 font-medium mb-10 max-w-2xl drop-shadow-md">
                Platform terpadu untuk mempermudah administrasi, komunikasi, dan layanan antar warga Rukun Tetangga (RT).
            </p>
            <div class="flex space-x-4 mt-4">
                <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-blueforest-900 font-bold rounded-full shadow-lg hover:bg-gray-100 transition-all hover:scale-105">
                    Masuk Sekarang
                </a>
                <a href="#about" class="px-8 py-4 border-2 border-white text-white font-bold rounded-full hover:bg-white/10 transition-all">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section id="about" class="min-h-screen flex flex-col justify-center pt-20">
            <div class="bg-white/20 backdrop-blur-md border border-white/20 p-10 md:p-16 rounded-3xl shadow-2xl max-w-4xl mx-auto text-white text-center">
                <h2 class="text-3xl md:text-5xl font-bold mb-8">Tentang Kami</h2>
                <p class="text-lg md:text-xl leading-relaxed text-blue-50">
                    ManageRT adalah solusi digital terkini yang dirancang khusus untuk memajukan tata kelola Rukun Tetangga. Kami menyatukan seluruh warga ke dalam satu platform cerdas yang transparan, efisien, dan inklusif. Dari pembayaran iuran hingga pengaduan masyarakat, semuanya dapat dilakukan dengan mudah melalui genggaman tangan.
                </p>
            </div>
        </section>

        <!-- SERVICES SECTION -->
        <section id="services" class="min-h-screen flex flex-col justify-center pt-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-5xl font-bold text-white drop-shadow-md">Layanan Kami</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Card 1 -->
                <div class="bg-white/20 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-xl hover:bg-white/30 transition-all text-white text-center">
                    <i class="fa-solid fa-file-signature text-5xl mb-6 text-blue-200"></i>
                    <h3 class="text-2xl font-bold mb-4">Surat Pengantar</h3>
                    <p class="text-blue-50">Ajukan surat pengantar secara online tanpa perlu ke rumah ketua RT. Proses cepat dan termonitor.</p>
                </div>
                <!-- Card 2 -->
                <div class="bg-white/20 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-xl hover:bg-white/30 transition-all text-white text-center">
                    <i class="fa-solid fa-money-bill-wave text-5xl mb-6 text-blue-200"></i>
                    <h3 class="text-2xl font-bold mb-4">Tagihan & Iuran</h3>
                    <p class="text-blue-50">Cek dan bayar tagihan iuran kebersihan atau keamanan bulanan langsung dari sistem dengan mudah.</p>
                </div>
                <!-- Card 3 -->
                <div class="bg-white/20 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-xl hover:bg-white/30 transition-all text-white text-center">
                    <i class="fa-solid fa-recycle text-5xl mb-6 text-blue-200"></i>
                    <h3 class="text-2xl font-bold mb-4">Bank Sampah</h3>
                    <p class="text-blue-50">Catat setoran sampah bulanan Anda dan tarik saldo tabungan bank sampah melalui aplikasi.</p>
                </div>
                <!-- Card 4 -->
                <div class="bg-white/20 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-xl hover:bg-white/30 transition-all text-white text-center">
                    <i class="fa-solid fa-shop text-5xl mb-6 text-blue-200"></i>
                    <h3 class="text-2xl font-bold mb-4">Direktori UMKM</h3>
                    <p class="text-blue-50">Temukan dan dukung usaha kecil menengah yang dimiliki oleh warga di lingkungan RT kita.</p>
                </div>
                <!-- Card 5 -->
                <div class="bg-white/20 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-xl hover:bg-white/30 transition-all text-white text-center">
                    <i class="fa-solid fa-shield-halved text-5xl mb-6 text-blue-200"></i>
                    <h3 class="text-2xl font-bold mb-4">Jadwal Ronda</h3>
                    <p class="text-blue-50">Pantau jadwal siskamling dan pastikan keamanan lingkungan selalu terjaga setiap malam.</p>
                </div>
                <!-- Card 6 -->
                <div class="bg-white/20 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-xl hover:bg-white/30 transition-all text-white text-center">
                    <i class="fa-solid fa-baby text-5xl mb-6 text-blue-200"></i>
                    <h3 class="text-2xl font-bold mb-4">Posyandu</h3>
                    <p class="text-blue-50">Jadwal dan data kesehatan balita serta lansia terpantau rutin melalui administrasi posyandu terpadu.</p>
                </div>
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section id="contact" class="min-h-[80vh] flex flex-col justify-center pt-20">
            <div class="bg-white/10 backdrop-blur-md border border-white/20 p-10 md:p-16 rounded-3xl shadow-2xl max-w-4xl mx-auto text-white w-full">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-5xl font-bold mb-4">Hubungi Kami</h2>
                    <p class="text-lg text-blue-100">Jika Anda memiliki pertanyaan lebih lanjut, jangan ragu untuk menghubungi pengurus.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <div>
                        <i class="fa-solid fa-location-dot text-4xl mb-4 text-white"></i>
                        <h4 class="font-bold text-xl mb-2">Alamat</h4>
                        <p class="text-blue-50">Balai Warga RT 01<br>Jl. Melati Indah No. 12</p>
                    </div>
                    <div>
                        <i class="fa-solid fa-phone text-4xl mb-4 text-white"></i>
                        <h4 class="font-bold text-xl mb-2">Telepon</h4>
                        <p class="text-blue-50">+62 812-3456-7890<br>(Ketua RT)</p>
                    </div>
                    <div>
                        <i class="fa-solid fa-envelope text-4xl mb-4 text-white"></i>
                        <h4 class="font-bold text-xl mb-2">Email</h4>
                        <p class="text-blue-50">admin@managert.com<br>info@managert.com</p>
                    </div>
                </div>
                
                <div class="mt-16 text-center border-t border-white/20 pt-8">
                    <p class="text-sm text-blue-200 font-medium tracking-wide">
                        Powered By <span class="font-bold text-white">Rics</span>
                    </p>
                </div>
            </div>
        </section>

    </div>
</x-guest-layout>
