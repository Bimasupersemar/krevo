 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
              <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <title>Document</title>
 </head>
 <body>
     <style>
    :root {
      --primary: #1357AB;
      --secondary: #1357AB;
      --accent: #1357AB;
      --dark: #1e293b;
      --light: #f8fafc;
    }
    
    * {
      font-family: 'Poppins', sans-serif;
    }
    
    body {
      background-color: var(--light);
      color: var(--dark);
      overflow-x: hidden;
    }
    
    /* Animasi untuk SVG */
    .logo-svg {
      width: 200px;
      height: auto;
      display: block;
      margin: 0 auto;
      opacity: 0;
      transform: scale(0.8);
      animation: fadeInScale 1.5s ease forwards;
    }
    
    .logo-svg path {
      stroke-dasharray: 1000;
      stroke-dashoffset: 1000;
      animation: draw 2.5s ease forwards;
      fill: var(--primary);
    }
    
    @keyframes fadeInScale {
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    
    @keyframes draw {
      to {
        stroke-dashoffset: 0;
      }
    }
    
    /* Gradient Background */
    .gradient-bg {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    }
    
    .gradient-text {
      background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    
    /* Animasi untuk elemen saat muncul di viewport */
    .fade-in {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }
    
    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }
    
    /* Animasi untuk card */
    .card {
      transition: all 0.4s ease;
      overflow: hidden;
      position: relative;
      z-index: 1;
    }
    
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
      z-index: -1;
      opacity: 0;
      transition: opacity 0.5s ease;
    }
    
    .card:hover::before {
      opacity: 1;
    }
    
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    /* Animasi untuk tombol */
    .btn {
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
      z-index: 1;
    }
    
    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.2);
      transition: all 0.5s ease;
      z-index: -1;
    }
    
    .btn:hover::before {
      left: 100%;
    }
    
    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    /* Animasi untuk portfolio card */
    .portfolio-card {
      transition: all 0.5s ease;
      overflow: hidden;
      border-radius: 1rem;
    }
    
    .portfolio-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 25px 30px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .portfolio-card img {
      transition: all 0.7s ease;
    }
    
    .portfolio-card:hover img {
      transform: scale(1.1);
    }
    
    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }
    
    /* Animasi untuk background gradient */
    .gradient-animate {
      background: linear-gradient(-45deg, var(--primary), var(--secondary), var(--accent), var(--primary));
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
    }
    
    @keyframes gradientShift {
      0% {
        background-position: 0% 50%;
      }
      50% {
        background-position: 100% 50%;
      }
      100% {
        background-position: 0% 50%;
      }
    }
    
    /* Navbar */
    .navbar {
      transition: all 0.3s ease;
    }
    
    .navbar.scrolled {
      background-color: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
     
    }
    
    /* Floating shapes */
    .shape {
      position: absolute;
      border-radius: 50%;
      filter: blur(40px);
      opacity: 0.6;
      z-index: -1;
    }
    
    .shape-1 {
      width: 300px;
      height: 300px;
      background-color: rgba(54, 57, 255, 0.3);
      top: -100px;
      right: -100px;
    }
    
    .shape-2 {
      width: 200px;
      height: 200px;
      background-color: rgba(0, 81, 255, 0.3);
      bottom: 50px;
      left: -50px;
    }
    
    .shape-3 {
      width: 150px;
      height: 150px;
      background-color: rgba(7, 36, 224, 0.3);
      top: 50%;
      right: 10%;
    }
    
    /* Animasi untuk teks */
    .text-animate {
      opacity: 0;
      animation: textFadeIn 1s ease forwards;
      animation-delay: 0.5s;
    }
    
    @keyframes textFadeIn {
      to {
        opacity: 1;
      }
    }
    
    /* Service icon animation */
    .service-icon {
      transition: all 0.3s ease;
    }
    
    .card:hover .service-icon {
      transform: scale(1.1) rotate(5deg);
    }
    
    /* Footer animation */
    .footer-animate {
      animation: footerFadeIn 1s ease forwards;
      animation-delay: 0.2s;
      opacity: 0;
    }
    
    @keyframes footerFadeIn {
      to {
        opacity: 1;
      }
    }
    
    /* Mobile menu animation */
    .mobile-menu {
      transform: translateX(100%);
      transition: transform 0.3s ease;
    }
    
    .mobile-menu.active {
      transform: translateX(0);
    }
  </style>
    <nav class="navbar fixed top-0 left-0 w-full z-50 py-4 px-6 bg-transparent opacity-90">
    <div class="max-w-7xl mx-auto flex justify-between items-center opacity-90">
      <div class="text font-bold gradient-text">Kreatif Evolusi</div>
      <div class="hidden md:flex space-x-5">
        <a href="{{ route('index') }}" class="font-medium hover:text-indigo-500 transition">Beranda</a>
        <a href="#tentang" class="font-medium hover:text-indigo-500 transition">Tentang</a>
        <a href="#layanan" class="font-medium hover:text-indigo-500 transition">Layanan</a>
        <a href="#portofolio" class="font-medium hover:text-indigo-500 transition">Produk</a>
        <a href="#kontak" class="font-medium hover:text-indigo-500 transition">Kontak</a>
      </div>
      <button id="mobile-menu-btn" class="md:hidden text-2xl">
        <i class="fas fa-bars"></i>
      </button>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu fixed top-0 right-0 w-64 h-full bg-white shadow-lg z-50 p-6">
      <button id="close-menu" class="absolute top-4 right-4 text-2xl">
        <i class="fas fa-times"></i>
      </button>
      <div class="mt-12 flex flex-col space-y-5">
        <a href="#beranda" class="font-medium hover:text-indigo-500 transition">Beranda</a>
        <a href="#tentang" class="font-medium hover:text-indigo-500 transition">Tentang</a>
        <a href="#layanan" class="font-medium hover:text-indigo-500 transition">Layanan</a>
        <a href="#portofolio" class="font-medium hover:text-indigo-500 transition">Portofolio</a>
        <a href="#kontak" class="font-medium hover:text-indigo-500 transition">Kontak</a>
      </div>
    </div>
  </nav>
 </body>
 </html>
 <script>
 
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeMenu = document.getElementById('close-menu');
    
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.add('active');
    });
    
    closeMenu.addEventListener('click', () => {
      mobileMenu.classList.remove('active');
    });
    
    // Close mobile menu when clicking on a link
    const mobileMenuLinks = mobileMenu.querySelectorAll('a');
    mobileMenuLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
      });
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
    
    // Animasi fade in saat scroll
    document.addEventListener('DOMContentLoaded', function() {
      const fadeElements = document.querySelectorAll('.fade-in');
      
      const fadeInOnScroll = function() {
        fadeElements.forEach(element => {
          const elementTop = element.getBoundingClientRect().top;
          const elementVisible = 150;
          
          if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('visible');
          }
        });
      };
      
      // Jalankan sekali saat halaman dimuat
      fadeInOnScroll();
      
      // Jalankan saat scroll
      window.addEventListener('scroll', fadeInOnScroll);
    });
  </script>

 