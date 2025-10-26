@include('layouts')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
<section id="portfolio" class="py-20 px-6 bg-gray-50">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-16 fade-in">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Pilihan Website</h2>
            <div class="w-24 h-1 bg-blue-700 mx-auto"></div>
            <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Kumpulan website yang telah kami buat dengan berbagai fitur dan teknologi modern</p>
        </div>

        <!-- Portfolio Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Portfolio Item 1 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/compro.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="Course Online" data-index="0">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Company Profile</h3>
                    <p class="text-gray-600 mb-4">Tingkatkan kepercayaan klien dengan website company profile modern, elegan, dan sesuai identitas bisnismu</p>
                    <div class="text-center">
                        <a href="https://ngertirasa.my.id" target="_blank">
                        <span class="text-blue-600 font-medium hover:text-blue-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                   </a>
                    </div>
                </div>
            </div>

            <!-- Portfolio Item 2 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/ecommerce.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="SAMARA" data-index="1">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">E-commerce</h3>
                    <p class="text-gray-600 mb-4">Tingkatkan penjualan bisnismu dengan website e-commerce modern, elegan, dan sesuai identitas brand. Hadirkan pengalaman belanja online yang mudah, cepat, dan aman bagi pelangganmu</p>
                    <div class="text-center">
                        <a href="https://ecommercekrevo.netlify.app/" target="_blank">
                            <span class="text-green-600 font-medium hover:text-green-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                        </a> 
                        </div>
                </div>
            </div>
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/berita.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="SAMARA" data-index="1">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Portal Berita</h3>
                    <p class="text-gray-600 mb-4">Dirancang dengan tampilan modern, responsif, serta mudah diakses agar pembaca dapat memperoleh berita terbaru kapan saja dan di mana saja</p>
                    <div class="text-center">
                        <a href="https://bimatesting.blogspot.com/" target="_blank">
                            <span class="text-green-600 font-medium hover:text-green-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                        </a> 
                        </div>
                </div>
            </div>

            <!-- Portfolio Item 3 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/cafe.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="Koperasi CKS" data-index="2">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Caffe & Resto</h3>
                    <p class="text-gray-600 mb-4">Website modern untuk café & resto: tampilkan menu, promo, dan reservasi online dengan mudah</p>
                    <div class="text-center">
                        <a href="https://cafekrevo.netlify.app/">
                        <span class="text-yellow-600 font-medium hover:text-yellow-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                    </a>
                    </div>
                </div>
            </div>

            <!-- Portfolio Item 4 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/sekolah.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="Band Skansa" data-index="3">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Website Sekolah</h3>
                    <p class="text-gray-600 mb-4">Website modern untuk sekolah: profil, informasi akademik, dan pendaftaran online dalam satu tempat</p>
                    <div class="text-center">
                        <a href="https://smakrevo.netlify.app/">
                          <span class="text-red-600 font-medium hover:text-red-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                         </a> 
                        </div>
                </div>
            </div>

            <!-- Portfolio Item 5 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/desa.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="Pilketos" data-index="4">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Website Desa</h3>
                    <p class="text-gray-600 mb-4">Website modern untuk desa: informasi, layanan publik, dan potensi desa dalam satu tempat</p>
                    <div class="text-center">
                        <a href="http://desakrevo.netlify.app">
                    
                          <span class="text-purple-600 font-medium hover:text-purple-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                    </a>
                </div>
            </div>

            <!-- Portfolio Item 6 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/travel.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="Absensi Karyawan" data-index="5">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Website Travel</h3>
                    <p class="text-gray-600 mb-4">Website modern untuk travel: paket wisata, pemesanan online, dan informasi destinasi dalam satu platform</p>
                    <div class="text-center">
                        <a href="https://travelkrevo.netlify.app/">
                        <span class="text-cyan-600 font-medium hover:text-cyan-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                </div>
                </a>
            </div>

            <!-- Portfolio Item 7 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/vote.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="E-commerce Kosmetik" data-index="6">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Website Voting</h3>
                    <p class="text-gray-600 mb-4">Website voting modern: transparan, aman, dan mudah digunakan untuk pilketos maupun pemilihan lainnya.</p>
                    <div class="text-center">
                        <a href="https://pilketoskrevo.netlify.app/">
                        <span class="text-pink-600 font-medium hover:text-pink-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                    </a>
                </div>
            </div>

            <!-- Portfolio Item 8 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/portoo.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="Beauty Store" data-index="7">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Website Portofolio</h3>
                    <p class="text-gray-600 mb-4">Website portofolio modern: tunjukkan karya, pengalaman, dan identitas profesionalmu dengan elegan</p>
                    <div class="text-center">
                        <a href="https://raflyfahreza.netlify.app/">
                        <span class="text-orange-600 font-medium hover:text-orange-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                    </a>
                </div>
            </div>

            <!-- Portfolio Item 9 -->
            <div class="card bg-white rounded-2xl shadow-lg overflow-hidden fade-in hover:shadow-xl transition-all duration-300 cursor-pointer">
                <img loading="lazy" src="images/futsal.png" 
                     class="portfolio-img w-full h-[200px] object-cover" alt="Kasir Penjualan" data-index="8">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-3">Website Booking Lapangan</h3>
                    <p class="text-gray-600 mb-4">Website futsal modern untuk booking lapangan online, cek jadwal, dan ikuti info turnamen dengan mudah</p>
                    <a href="https://futsalgokrevo.netlify.app/">
                    <div class="text-center">
                        <span class="text-lime-600 font-medium hover:text-lime-800 transition">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-16 fade-in">
            <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center">
                <div class="flex items-center justify-between w-full max-w-md">
                    <div class="text-center flex-1">
                        <p class="text-sm text-gray-700 leading-5">
                            Showing <span class="font-medium">1</span> to <span class="font-medium">9</span> of <span class="font-medium">19</span> results
                        </p>
                    </div>
                </div>
            </nav>
            
            <div class="flex justify-center mt-4">
                <span class="relative z-0 inline-flex shadow-sm rounded-lg">
                    <!-- Previous Button (Disabled) -->
                    <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 cursor-not-allowed rounded-l-lg">
                        <i class="fas fa-chevron-left"></i>
                    </span>

                    <!-- Page Numbers -->
                    <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-blue-700 border border-blue-700">1</span>
                    <a href="#" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:text-gray-500 hover:bg-gray-50 transition duration-150">2</a>
                    <a href="#" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:text-gray-500 hover:bg-gray-50 transition duration-150">3</a>

                    <!-- Next Button -->
                    <a href="#" class="relative inline-flex items-center px-3 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:text-gray-400 hover:bg-gray-50 transition duration-150">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </span>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="portfolio-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity bg-black bg-opacity-90" aria-hidden="true"></div>

            <!-- Modal panel -->
            <div class="inline-block w-full max-w-4xl my-8 overflow-hidden text-left align-middle transition-all transform bg-transparent shadow-xl rounded-2xl">
                <!-- Close button -->
                <div class="flex justify-end p-4">
                    <button type="button" id="close-modal" class="text-white hover:text-gray-300 transition-colors bg-white bg-opacity-20 hover:bg-opacity-30 rounded-full p-2">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Image container -->
                <div class="px-4 pb-4">
                    <div class="relative">
                        <img id="modal-image" src="" alt="" class="w-full h-auto max-h-[70vh] object-contain mx-auto rounded-2xl">
                        
                        <!-- Navigation arrows -->
                        <button id="prev-image" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-3 rounded-full transition-all">
                            <i class="fas fa-chevron-left text-lg"></i>
                        </button>
                        <button id="next-image" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-3 rounded-full transition-all">
                            <i class="fas fa-chevron-right text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>
    <script>
        // Initialize AOS
        AOS.init();

        // Portfolio modal functionality
        const portfolioImages = document.querySelectorAll('.portfolio-img');
        const modal = document.getElementById('portfolio-modal');
        const modalImage = document.getElementById('modal-image');
        const closeModal = document.getElementById('close-modal');
        const prevButton = document.getElementById('prev-image');
        const nextButton = document.getElementById('next-image');
        
        let currentImageIndex = 0;
        const images = Array.from(portfolioImages).map(img => ({
            src: img.src,
            alt: img.alt
        }));

        // Open modal
        portfolioImages.forEach((img, index) => {
            img.addEventListener('click', () => {
                currentImageIndex = index;
                showModal();
            });
        });

        // Close modal
        closeModal.addEventListener('click', hideModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) hideModal();
        });

        // Navigation
        prevButton.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            updateModalImage();
        });

        nextButton.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex + 1) % images.length;
            updateModalImage();
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (!modal.classList.contains('hidden')) {
                if (e.key === 'Escape') hideModal();
                if (e.key === 'ArrowLeft') prevButton.click();
                if (e.key === 'ArrowRight') nextButton.click();
            }
        });

        function showModal() {
            modal.classList.remove('hidden');
            updateModalImage();
            document.body.style.overflow = 'hidden';
        }

        function hideModal() {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function updateModalImage() {
            modalImage.src = images[currentImageIndex].src;
            modalImage.alt = images[currentImageIndex].alt;
        }
    </script>