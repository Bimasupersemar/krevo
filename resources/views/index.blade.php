@include('layouts')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KREVO - Desain & Digital Solution</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
  <!-- Navbar -->
  {{-- <nav class="navbar fixed top-0 left-0 w-full z-50 py-4 px-6 bg-transparent opacity-90">
    <div class="max-w-7xl mx-auto flex justify-between items-center opacity-90">
      <div class="text font-bold gradient-text">Kreasi Evolusi</div>
      <div class="hidden md:flex space-x-4">
        <a href="#beranda" class="font-medium hover:text-indigo-500 transition">Beranda</a>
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
      <div class="mt-12 flex flex-col space-y-6">
        <a href="#beranda" class="font-medium hover:text-indigo-500 transition">Beranda</a>
        <a href="#tentang" class="font-medium hover:text-indigo-500 transition">Tentang</a>
        <a href="#layanan" class="font-medium hover:text-indigo-500 transition">Layanan</a>
        <a href="#portofolio" class="font-medium hover:text-indigo-500 transition">Portofolio</a>
        <a href="#kontak" class="font-medium hover:text-indigo-500 transition">Kontak</a>
      </div>
    </div>
  </nav> --}}

  <section id="beranda" class="min-h-screen flex flex-col items-center justify-center text-center px-4 pt-16 relative overflow-hidden">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    
    <div class="max-w-4xl mx-auto z-10">
      <svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" width="297mm" height="420mm" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" class="logo-svg"
      viewBox="0 0 29700 42000"
       xmlns:xlink="http://www.w3.org/1999/xlink"
       xmlns:xodm="http://www.corel.com/coreldraw/odm/2003">
       <defs>
        <style type="text/css">
         <![CDATA[
          .fil0 {fill:#1a1ee4}
         ]]>
        </style>
       </defs>
       <g id="Layer_x0020_1">
        <g id="_2606130140128">
         <path class="fil0" d="M11076.27 20049.38c32.16,-38.5 91.47,-64.45 130.39,-92.2 123.11,-87.83 253.85,-213.19 358.03,-323.94 232.85,-247.55 258.18,-427.5 350.04,-550.95l-4.34 2115.94 -834.12 -1148.85zm-5577.16 -747.95c58.34,-50.13 139.95,-167.51 208.82,-243.9l604.96 -728.33c71.55,-92.51 133.89,-155.62 207.01,-247.67 62.3,-78.34 547.23,-689.1 616.94,-720.31l-2.65 3959.16c-44.8,-18.23 -45.52,-30.44 -67.1,-61.76 -30.67,-44.42 -14.12,-22.38 -51.7,-62.04 -33.44,-35.31 -65.18,-86.21 -98.89,-128.55l-612.71 -752.71c-116.58,-159.49 -757.66,-908.02 -804.68,-1013.89zm3404.09 -91.05c-15.89,-220.72 -1.49,-725.03 -2.57,-998.3 -0.88,-233.42 -23.37,-202.91 99.38,-216.11 547.96,-59 1347.77,-240.72 1252.23,602.16 -22.3,196.69 -132.24,331.04 -252.54,412.19 -152.59,102.83 -305.17,139.26 -517.48,156.11 -112.01,8.91 -498.87,67.14 -579.02,43.95zm14860.71 -2728.27c383.67,-34.01 697.44,163.41 858.93,364.66 545.19,679.43 226.21,2167.81 -941.92,2255.56 -772.9,58.04 -1177.25,-551.45 -1133.8,-1345.27 38,-693.6 538.21,-1214.8 1216.79,-1274.95zm-2535.46 -13.05c20.73,-94.47 275.61,-680.16 331.73,-817.51 32.97,-80.69 111.01,-190.89 82.84,-275.65l-1713.66 174.58c-48.87,79.5 -127.56,293.54 -166.48,399.37 -233.43,634.4 -538.02,1330.8 -791.1,1972.73 -52.85,134.04 -105.71,263.05 -157.92,394.91 -50.67,127.98 -98.53,268.97 -154.23,392.03 -88.71,-64.14 -1061.14,-2486.33 -1252.53,-2909.15l-5491.03 554.64 -5.68 1186.82c-32.55,-37.32 -87.56,-169.98 -132.43,-232.78 -153.08,-214.15 -322.75,-383.05 -562.97,-509.22 -751.4,-394.8 -1650.32,-239.99 -2479.34,-146.02 -431.46,48.9 -871.36,87.09 -1303.58,129.93 -144.68,14.36 -186.33,11.25 -321.45,50.25 -183.21,52.9 -1013.42,97.16 -1294.48,134.66 -204.33,27.29 -135.32,-5.18 -244.71,114.46l-1297.49 1563.38c-28.52,36.63 -54.43,59.66 -81.91,96.74 -25.37,34.24 -50.21,68.32 -77.96,101.3 -52.05,61.99 -100.23,153.2 -178.84,183.83l0.07 -1857.88c-90.63,-20.92 -1522.19,134.74 -1736.84,160.68l6.25 5248.28 1726.56 -179.04c26.41,-176.65 4.23,-838.23 4.95,-1066.55 0.89,-288.77 8.3,-217.65 145.3,-391.8 80.8,-102.72 158.95,-200.34 245.59,-295.69 40.84,23.69 1230.19,1470.45 1297.56,1580.23 174.58,22.54 1372.83,-129.7 1653.62,-155.35 285.98,-26.1 516.33,-73.89 801.84,-103.25 265.29,-27.33 547.96,-69.4 813.13,-82.53 32.17,-182.91 10.37,-897.08 7.1,-1169.74 -0.8,-66.79 -13.32,-104.25 19.12,-136.5 24.95,-24.83 423.93,-65.64 445.12,-58.23 45.84,15.93 542.78,728.34 631.76,847.49 51.4,68.82 227.01,351 278.26,372.26 50.9,21.15 1343.12,-129.97 1510.67,-147.94 124.8,-13.35 265.06,-0.92 407.24,-15.24 120.03,-12.05 248.62,-22.49 366.89,-36.62 748.03,-89.32 1499.09,-159.3 2248.3,-225.36l1315.83 -132.24c55.01,-6.49 140.88,-1.84 154.35,-44.6l-5.49 -1310.23 -2619.8 256.15 2.57 -670.37c313.92,-66.1 2101.48,-174.69 2212.18,-242.91 15.01,-129.47 17.43,-1188.73 -10.82,-1258.98 -136.19,-9.17 -393.03,40.27 -546.35,50.37 -183.6,12.09 -367.54,40.42 -549.8,57.42 -197.15,18.39 -975.88,115.24 -1107.89,97.96l8.33 -598.13c280.14,-27.94 2318.89,-255.46 2399.54,-220.95 25.68,18.54 48.75,87.83 62.64,118.58l1173.04 2663.02c133.04,298.6 263.36,635.94 408.12,925.98 74.93,12.05 1652.93,-143.18 1741.26,-168.71 25.71,-15.73 40.11,-70.39 50.82,-97.15l1136.07 -2798.45c38.88,-99.65 120.38,-324.63 168.43,-396.25 -76.46,712.94 -59.69,1302.89 332.85,1914.3 25.14,39.12 41.3,61.53 66.52,96.16 30.25,41.53 45.34,67.71 68.33,94.39 212.54,247.05 442.78,449.31 735.01,596.67 302.9,152.74 655.94,266.28 1040.8,296.15 1024.44,79.53 1822.37,-208.98 2539.68,-769.22 200.34,-156.46 197.31,-186.78 339.3,-327.09 198.87,-196.57 378.6,-508.8 516.02,-816.27 288.62,-645.61 315.76,-1591.83 -4.84,-2231.33 -81.38,-162.3 -143.18,-291.35 -250.77,-415.57 -57.62,-66.52 -93.24,-131.82 -151.4,-190.05 -108.25,-108.28 -235.8,-218.53 -364.17,-302.13 -70.55,-45.99 -124.79,-81.04 -200.68,-124.3 -141.72,-80.72 -298.6,-145.52 -467.15,-198.76 -1049.09,-331.42 -2309.95,-55.35 -3131.71,612.06l-179.8 161.22c-112.13,80.81 -233.66,231.24 -321.64,344.4 -48.48,62.34 -80.61,130.05 -138.65,182.34z"/>
         <path class="fil0" d="M22250.9 14917.27c51.74,64.1 24.79,138.11 205.98,53.7 72.81,-33.93 155.92,-66.68 232.65,-92.59 546.16,-184.48 1120.03,-282.56 1706.6,-226.9 376.26,35.74 740.5,120.65 1049.59,266.13 629.98,296.53 957.49,683.96 1451.98,1181.48 987.21,993.31 1071.31,2720.29 256.11,3880.35 -269.7,383.86 -165.71,236.5 -451.84,539.98 -54.78,58.12 -96.89,106.1 -166.82,158.8 -66.14,49.83 -116.58,102.84 -187.87,153.2 -197.84,139.69 -379.9,253.58 -607.76,367.74 -297.41,148.97 -620.62,246.05 -978.53,320.71 -810.52,169.01 -1560,55.05 -2232.83,-251.54 -420.17,-191.47 -613.33,-418.49 -927.6,-714.56 -96.96,-91.35 -410.5,-452.3 -509.61,-474.79 -57.42,177.03 -598.78,1548.41 -712.32,1771.12 -138.88,33.63 -335.31,36.82 -484.13,52.94l-1461.54 149.63c-248.13,27.17 -246.21,73.74 -396.87,-78.69l-410.54 -402.21c-53.24,-58.89 -76.89,-83.72 -127.17,-132.78 -81.38,-79.34 -130.97,-298.1 -187.4,-336.03l-9.17 1048.9c-38.74,18.8 -41.46,16.46 -91.52,22.53l-727.6 72.24c-957.88,95.73 -1923.44,166.21 -2878.9,290.08l-827.22 80.38c-284.32,20.62 -1984.9,225.86 -2047.35,194.2 -121.99,-141.95 -263.4,-262.79 -393.15,-400.64 -93.39,-99.22 -211.54,-186.13 -289.31,-296.57 -38.93,-55.31 -37.5,-71.51 -95.93,-100.11 -5.07,180.34 25.22,761.2 -9.4,889.94l-3794.33 374.15 -309.51 -301.6c-198.38,-215 -383.36,-382.36 -574.67,-611.45 -41.31,-49.48 -220.53,-291.19 -269.24,-312.69l-8.1 1344.39 -2497.23 245.82c-41.5,-84.91 -581.16,-614.48 -665.11,-665.95l6.6 -6015.3 2481.03 -253.81 131.09 137.81c2.38,2.38 5.87,5.64 8.21,8.02 2.34,2.38 5.65,5.79 7.99,8.17 27.98,28.6 45.48,45.61 71.89,74.36l325.44 322.63c7.87,9.52 8.02,18.85 24.11,40.11 62.49,-47.56 400.86,-466.84 468.34,-552.79 14.67,-18.62 110.48,-134.5 120.07,-140.34 43.8,-26.6 1495.94,-156.73 1600.96,-171.51l914.59 -90.09c993.38,-69.09 2230.06,-394.03 3182.3,16.35 58.42,25.22 127.02,52.48 181.41,79.12 61.04,29.94 99.57,70.09 168.02,84.37l15.54 -520.97c26.14,-24.76 6084.36,-628.8 6105.05,-621.74l379.63 386.32c124.34,127.01 272.2,226.24 351.81,412.49 56.01,131.01 415.8,1009.74 454.8,1052.16 32.01,-38.43 378.56,-905.3 420.48,-1021.26l413.45 -1019.68c0.96,-5.8 4.57,-6.87 6.6,-14.74l2588.25 -258.99zm-1023.75 5799.26c61.14,32.21 157.53,142.91 210.43,195.5l419.48 360.52c1131.11,860.69 2757.72,842.92 3986.6,273.92 185.37,-85.83 342.17,-180.99 502.93,-277.26 75.89,-45.41 156.5,-104.1 230.24,-159.8 38.08,-28.75 72.71,-58.04 108.52,-86.56 44.07,-35.12 80.84,-60.3 107.98,-87.33 265.9,-264.59 518.75,-492.72 716.66,-842.65 445.85,-788.21 666.88,-1559.69 510.07,-2516.42 -70.89,-432.65 -215.26,-826.76 -413.68,-1146.28 -309.39,-498.25 -533.1,-640.47 -912.7,-1037.61 -472.92,-494.75 -991.43,-848.36 -1720.42,-1011.08 -638.62,-142.49 -1441.89,-136.85 -2075.68,56.23 -564.42,171.93 -2826.2,346.47 -3495.76,406.89l-513.18 1286.7c-12.25,29.67 -25.76,58.81 -38.66,91.32 -32.7,82.53 -22.91,58.23 -51.97,77.54l-244.4 -600.17 -407.97 -420.55c-425.28,-385.78 -23.64,-295.3 -1129.39,-193.96 -283.02,25.91 -563.58,54.08 -848.79,80.22 -557.47,51.09 -1113.57,119.3 -1668.4,166.33 -277.38,23.53 -561.2,64.83 -840.88,89.01 -270.81,23.38 -559.09,46.91 -829.64,81.04 -425.39,53.66 -830.47,80.84 -1253.83,124.6 -102.34,10.59 -327.89,25.83 -410.54,47.1l-3.11 289.23c-56.23,8.1 -271.89,-67.32 -358.68,-84.48 -131.58,-26.03 -261.4,-47.37 -397.71,-58.92 -266.59,-22.58 -589.26,-22.73 -854.28,11.09 -268.59,34.28 -544.58,43.53 -816.62,78.88 -260.91,33.86 -551.45,55.24 -815.47,77.96 -524.01,45.11 -1099.45,97.35 -1617.62,169.17 -248.24,34.43 -554.64,61.72 -804.8,80.88 -255.34,19.58 -186.55,-7.91 -363.97,210.89l-143.07 181.07 -168.24 -163.26c-2.23,-2.45 -5.38,-6.1 -7.64,-8.48l-65.72 -63.99c-13.43,-13.63 -13.55,-12.9 -24.53,-23.76l-54.08 -50.63 -3199.31 326.47 -0.12 6723.33c75.43,46.75 263.87,247.05 338.45,322.86 83.99,85.37 280.37,261.25 326.13,346.7l3216.7 -320.52 6.21 -676.36c72.48,24.83 458.33,453.57 568.61,562.51 75.59,74.66 152.28,39.3 287.17,27.71 562.7,-48.25 4009.37,-381.67 4093.09,-419.21l-1.89 -274.81c94.89,50.94 182.68,188.94 280.38,259.03l7085.42 -708.41 5.29 -272.81c35.16,19.23 196.15,204.1 237.69,244.06l2710.89 -270.31c106.4,-213.93 212.15,-498.56 303.86,-732.75 49.78,-127.21 101.34,-246.86 151.05,-369.24 47.17,-116.11 93.73,-258.37 148.9,-371.15z"/>
         <path class="fil0" d="M23585.77 18700.12c152.08,24.11 310.61,-35.66 419.25,-99.11 146.78,-85.72 192.62,-115.12 278.56,-240.76 158.69,-232 226.67,-498.63 197.57,-837.08 -313.91,-18.35 -574.09,185.75 -691.17,342.67 -152.32,204.14 -229.16,516.18 -204.21,834.28z"/>
        </g>
       </g>
      </svg>
      
      <h1 class="text-4xl md:text-6xl font-bold mt-8 mb-6 text-animate">
        <span class="gradient-text">Solusi Kreatif</span> untuk Desain dan Produk Digital
      </h1>
      <p class="text-lg md:text-xl max-w-2xl mx-auto mb-10 text-gray-600 text-animate">
        Kami membantu brand kamu tampil beda melalui desain grafis, website, dan produk digital yang inovatif.
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="#layanan" class="btn gradient-bg text-white px-8 py-4 rounded-full font-semibold inline-flex items-center justify-center">
          Lihat Layanan <i class="fas fa-arrow-down ml-2"></i>
        </a>
        <a href="#kontak" class="btn bg-white text-indigo-600 border border-indigo-200 px-8 py-4 rounded-full font-semibold inline-flex items-center justify-center">
          Hubungi Kami <i class="fas fa-phone ml-2"></i>
        </a>
      </div>
    </div>
    <br>
    
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
      
    </div>
  </section>

  <!-- About Us -->

  <!-- Layanan -->
  <section id="layanan" class="py-20 px-6 bg-gray-50">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16 fade-in">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Layanan Kami</h2>
        <div class="w-24 h-1 bg-blue-700 mx-auto"></div>
        <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Kami menyediakan berbagai layanan kreatif untuk membantu brand kamu tampil menonjol</p>
      </div>
      
      <div class="grid md:grid-cols-3 gap-8">
        <div class="card bg-white rounded-2xl shadow-lg p-8 fade-in">
          <div class="service-icon bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-paint-brush text-indigo-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold mb-3 text-center">Desain Grafis</h3>
          <p class="text-gray-600 text-center">Kami membuat logo, branding, poster, feed Instagram, dan semua kebutuhan visual kamu.</p>
          <div class="mt-6 text-center">
            <a href="https://wa.me/+6285135935789" class="text-indigo-600 font-medium hover:text-indigo-800 transition">Pesan Sekarang <i class="fas fa-arrow-right ml-1"></i></a>
          </div>
        </div>
        
        <div class="card bg-white rounded-2xl shadow-lg p-8 fade-in">
          <div class="service-icon bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-laptop-code text-purple-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold mb-3 text-center">Website & UI/UX</h3>
          <p class="text-gray-600 text-center">Membuat website profesional, landing page, dan UI aplikasi dengan desain modern dan responsif.</p>
          <div class="mt-6 text-center">
            <a href="https://wa.me/+6285135935789" class="text-purple-600 font-medium hover:text-purple-800 transition">Pesan Sekarang <i class="fas fa-arrow-right ml-1"></i></a>
          </div>
        </div>
        
        <div class="card bg-white rounded-2xl shadow-lg p-8 fade-in">
          <div class="service-icon bg-pink-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-mobile-alt text-pink-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold mb-3 text-center">Produk Digital</h3>
          <p class="text-gray-600 text-center">Template, plugin, aset desain, dan produk digital lainnya yang bisa langsung kamu gunakan.</p>
          <div class="mt-6 text-center">
            <a href="https://wa.me/+6285135935789" class="text-pink-600 font-medium hover:text-pink-800 transition">Pesan Sekarang <i class="fas fa-arrow-right ml-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

    <section id="layanan" class="py-20 px-6 bg-gray-50">
  <div class="max-w-7xl mx-auto">
    <div class="text-center mb-16 fade-in">
      <h2 class="text-3xl md:text-4xl font-bold mb-4">Paket Website</h2>
      <div class="w-24 h-1 bg-blue-700 mx-auto"></div>
      <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
        Pilih grade website sesuai kebutuhan dan budget kamu
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      <!-- Paket Basic -->
      <div class="card bg-white rounded-2xl shadow-lg p-8 fade-in text-center border-2">
        <img src="images/epic.jpg" alt="Basic" class="mx-auto mb-6 rounded-lg">
        <h3 class="text-xl font-semibold mb-2 text-green-600">Epic</h3>
        <p class="text-2xl font-bold text-green-600 mb-4">Rp 500.000</p>
<ul class="text-gray-600 mb-6 space-y-2">
  <li>Domain & Hosting</li>
  <li>Desain simple</li>
  <li>SSL gratis & SEO dasar</li>
  <li>Support & maintenance</li>
</ul>


        <a href="https://wa.me/+6285135935789" class="bg-green-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-green-800 transition">
          Pesan Sekarang
        </a>
      </div>

      <!-- Paket Standard -->
      <div class="card bg-white rounded-2xl shadow-lg p-8 fade-in text-center border-2">
        <img src="images/legend.jpg" alt="Standard" class="mx-auto mb-6 rounded-lg">
        <h3 class="text-xl font-semibold mb-2 text-yellow-500">Legend</h3>
        <p class="text-2xl font-bold text-yellow-500 mb-4">Rp 1.500.000</p>
      <ul class="text-gray-600 mb-6 space-y-2">
  <li>Domain populer (.com/.id) </li>
  <li>Tampilan modern</li>
  <li>Menu lebih lengkap + fitur</li>
  <li>SEO standar dan layanan support</li>
</ul>

        <a href="https://wa.me/+6285135935789" class="bg-yellow-500 text-white px-5 py-2 rounded-lg font-medium hover:bg-yellow-700 transition">
          Pesan Sekarang
        </a>
      </div>

      <!-- Paket Premium -->
      <div class="card bg-white rounded-2xl shadow-lg p-8 fade-in text-center border-2">
        <img src="images/mythic.jpg" alt="Premium" class="mx-auto mb-6 rounded-lg">
        <h3 class="text-xl font-semibold mb-2 text-purple-600">Mythic</h3>
        <p class="text-2xl font-bold text-purple-600 mb-4">Rp 3.500.000</p>
       <ul class="text-gray-600 mb-6 space-y-2">
  <li>Domain eksklusif </li>
  <li>Desain profesional full custom</li>
  <li>E-commerce & blog</li>
  <li>SEO lanjutan dan support prioritas</li>
</ul>

        <a href="https://wa.me/+6285135935789" class="bg-purple-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-purple-700 transition">
          Pesan Sekarang
        </a>
      </div>

    </div>
    
  </div>
  <div class="text-center mt-12">
<a href="{{ route('website') }}" 
   class="bg-white text-blue-600 px-8 py-3 rounded-xl font-semibold border-2 border-blue-600 hover:bg-blue-600 hover:text-blue-800 transition">
   🌐 Jelajahi Website
</a>

</div>

</section>
<section id="cara-mulai" class="py-20 px-6 bg-white">
  <div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-16 fade-in">
      <h2 class="text-3xl md:text-4xl font-bold mb-4">Cara Memulai</h2>
      <div class="w-24 h-1 bg-indigo-500 mx-auto"></div>
      <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
        Pilih kondisi yang sesuai, tim <span class="font-semibold text-indigo-600">Krevo</span> siap membantu dari awal hingga website online.
      </p>
    </div>

    <!-- Grid -->
    <div class="grid md:grid-cols-3 gap-8">
      <!-- Card 1 -->
      <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 fade-in">
        <div class="p-6">
          <h3 class="text-xl font-semibold mb-2">✅ Sudah siap dengan materi</h3>
          <p class="text-gray-600 mb-6">
            Kirimkan konten / materi website yang telah disusun kepada tim Krevo.
            <span class="font-semibold">Website Anda akan online dalam 48 jam.</span>
          </p>
          <a href="#upload" class="inline-block bg-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
            Kirim Materi
          </a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 fade-in">
        <div class="p-6">
          <h3 class="text-xl font-semibold mb-2">📄 Punya brosur atau materi lain</h3>
          <p class="text-gray-600 mb-6">
            Tim kami akan bantu aplikasikan konten dari brosur / materi lain yang telah Anda miliki ke dalam website.
          </p>
          <a href="#brosur" class="inline-block bg-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
            Kirim Brosur
          </a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 fade-in">
        <div class="p-6">
          <h3 class="text-xl font-semibold mb-2">✍️ Belum punya materi</h3>
          <p class="text-gray-600 mb-6">
            Jangan khawatir, tim kami juga dapat membantu menulis konten yang sesuai identitas bisnis Anda.
          </p>
          <a href="#konten" class="inline-block bg-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
            Minta Bantuan Konten
          </a>
        </div>
      </div>
    </div>
  </div>
</section>



    <section id="portofolio" class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16 fade-in">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Produk Kami</h2>
        <div class="w-24 h-1 bg-indigo-500 mx-auto"></div>
        <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Hasil karya terbaik yang telah kami ciptakan untuk klien-klien kami</p>
      </div>
      
      <div class="grid md:grid-cols-3 gap-8">
        @forelse ($produks as $item)
        <div class="portfolio-card bg-white rounded-2xl shadow-lg fade-in">
          <div class="overflow-hidden">
            <img src="{{ asset('uploads/' . $item->gambar) }}"
                 alt="{{ $item->nama }}"
                 class="w-full h-full object-cover">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-semibold mb-2">{{ $item->nama }}</h3>
            <p class="text-gray-600 mb-4">{{ $item->deskripsi }}</p>
            <div class="flex justify-between items-center">
             
              <a href="#" class="text-indigo-600 hover:text-indigo-800 transition">
                 <p class="btn py-2 bg-blue-100 text-purple-500 px-2 rounded-md font-semibold inline-flex items-center justify-center"> <span class="text-indigo-600 font-semibold">Rp{{ $item->harga }}</span></p>
              </a>
            </div>
          </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-3 text-center py-10 fade-in">Belum ada produk ditambahkan.</p>
        @endforelse
      </div>
    </div>
  </section>




  <section id="tentang" class="py-20 px-6 bg-gradient-to-b from-white via-blue-200 to-blue-400 p-6 text-white">
    <div class="max-w-5xl mx-auto">
      <div class="text-center mb-16 fade-in">
        <h2 class="text-3xl md:text-4xl font-bold mb-4 text-blue-600">Tentang Krevo</h2>
        <div class="w-24 h-1 bg-indigo-500 mx-auto"></div>
      </div>
      
      <div class=" grid md:grid-cols-2 gap-12 items-center">
         <div class="fade-in">
          <div class="relative">
            <div class="absolute -inset-4 "></div>
            <div class="relative bg-white rounded-2xl shadow-xl overflow-hidden">
              <img src="images/disun.jpg" alt="Team working" class="w-full h-auto">
            </div>
          </div>
        </div>
        <div class="fade-in">
           <p class="text-lg text-gray-600 leading-relaxed max-w-3xl mx-auto">
      <strong>KREVO</strong>, <em>Kreasi Evolusi</em> startup kreatif yang berfokus pada desain visual 
      dan pengembangan produk digital. Kami percaya bahwa desain yang baik mampu 
      mengubah cara orang melihat brand kamu.
    </p>
    <br>
          <p class="text-lg text-gray-600 mb-6 leading-relaxed">
            Dengan tim yang berpengalaman dan passion yang tinggi, kami siap membantu mewujudkan visi brand kamu melalui solusi kreatif yang inovatif dan efektif.
          </p>
          <div class="flex flex-wrap gap-4">
            <div class="bg-indigo-50 rounded-lg p-4 flex-1 min-w-[150px]">
              <div class="text-3xl font-bold text-indigo-600 mb-1">50+</div>
              <div class="text-gray-600">Proyek Selesai</div>
            </div>
            <div class="bg-blue-50 rounded-lg p-4 flex-1 min-w-[150px]">
              <div class="text-3xl font-bold text-indigo-600 mb-1">30+</div>
              <div class="text-gray-600">Klien Puas</div>
            </div>
            <div class="bg-blue-50 rounded-lg p-4 flex-1 min-w-[150px]">
              <div class="text-3xl font-bold text-indigo-600 mb-1">5+</div>
              <div class="text-gray-600">Tahun Pengalaman</div>
            </div>
          </div>
        </div>
       
      </div>
    </div>
  </section>
  <!-- FAQ Section - Krevo Style (Tailwind CSS) - Full Width FAQ -->
<section id="faq" class="py-20 px-6 bg-gradient-to-b from-white via-blue-200 to-blue-400 text-gray-800">
  <div class="max-w-7xl mx-auto">
    <div class="text-center mb-12 fade-in">
      <h2 class="text-3xl md:text-5xl font-bold mb-4 text-blue-600">Pertanyaan yang Sering Diajukan</h2>
      <div class="w-32 h-1 bg-indigo-500 mx-auto"></div>
      <p class="mt-4 text-lg text-gray-700 max-w-3xl mx-auto">Butuh bantuan? Berikut jawaban singkat untuk pertanyaan umum tentang layanan dan proses kami.</p>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-1 lg:grid-cols-1 gap-6 fade-in">
      <!-- Accordion items -->
      <div class="bg-white/80 rounded-2xl shadow p-6">
        <button class="w-full text-left flex justify-between items-center p-3 rounded-lg focus:outline-none faq-toggle" aria-expanded="false">
          <span class="font-semibold text-gray-800">Apa itu KREVO dan layanan utamanya?</span>
          <svg class="w-6 h-6 text-indigo-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="faq-panel mt-2 max-h-0 overflow-hidden transition-all duration-300 text-gray-700">
          KREVO (Kreatif Evolusi) adalah startup kreatif yang fokus pada desain visual dan produk digital. Kami membantu brand lewat desain, UI/UX, dan pengembangan web.
        </div>
      </div>

      <div class="bg-white/80 rounded-2xl shadow p-6">
        <button class="w-full text-left flex justify-between items-center p-3 rounded-lg focus:outline-none faq-toggle" aria-expanded="false">
          <span class="font-semibold text-gray-800">Bagaimana proses pengerjaan proyek?</span>
          <svg class="w-6 h-6 text-indigo-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="faq-panel mt-2 max-h-0 overflow-hidden transition-all duration-300 text-gray-700">
          Proses umumnya meliputi: briefing → konsep → revisi → finalisasi → serah terima. Lama tiap tahap disesuaikan dengan skala proyek.
        </div>
      </div>

      <div class="bg-white/80 rounded-2xl shadow p-6">
        <button class="w-full text-left flex justify-between items-center p-3 rounded-lg focus:outline-none faq-toggle" aria-expanded="false">
          <span class="font-semibold text-gray-800">Berapa estimasi biaya untuk desain dan website?</span>
          <svg class="w-6 h-6 text-indigo-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="faq-panel mt-2 max-h-0 overflow-hidden transition-all duration-300 text-gray-700">
          Estimasi tergantung ruang lingkup: desain logo, branding, atau website. Untuk paket basic biasanya mulai dari paket entry-level — hubungi kami untuk penawaran spesifik.
        </div>
      </div>

      <div class="bg-white/80 rounded-2xl shadow p-6">
        <button class="w-full text-left flex justify-between items-center p-3 rounded-lg focus:outline-none faq-toggle" aria-expanded="false">
          <span class="font-semibold text-gray-800">Apakah ada garansi revisi?</span>
          <svg class="w-6 h-6 text-indigo-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="faq-panel mt-2 max-h-0 overflow-hidden transition-all duration-300 text-gray-700">
          Ya — setiap paket mencantumkan jumlah revisi. Bila butuh revisi tambahan, kami akan sampaikan estimasi waktu dan biaya tambahan terlebih dahulu.
        </div>
      </div>

      <div class="bg-white/80 rounded-2xl shadow p-6">
        <button class="w-full text-left flex justify-between items-center p-3 rounded-lg focus:outline-none faq-toggle" aria-expanded="false">
          <span class="font-semibold text-gray-800">Bagaimana cara memulai proyek dengan KREVO?</span>
          <svg class="w-6 h-6 text-indigo-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="faq-panel mt-2 max-h-0 overflow-hidden transition-all duration-300 text-gray-700">
          Kirim briefing singkat lewat formulir kontak atau email. Tim kami akan merespon dengan langkah selanjutnya dan estimasi waktu.
        </div>
      </div>

    </div>
  </div>
<script>
  document.querySelectorAll('.faq-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      const panel = btn.nextElementSibling;
      const icon = btn.querySelector('svg');

      // Tutup semua dulu
      document.querySelectorAll('.faq-toggle').forEach(b => {
        b.setAttribute('aria-expanded', 'false');
        b.nextElementSibling.style.maxHeight = null;
        b.querySelector('svg').style.transform = '';
      });

      if (!expanded) {
        btn.setAttribute('aria-expanded', 'true');
        panel.style.maxHeight = panel.scrollHeight + 'px';
        icon.style.transform = 'rotate(180deg)';
      }
    });
  });

  // Auto-expand kalau ada yang default sudah terbuka
  window.addEventListener('load', () => {
    document.querySelectorAll('.faq-toggle[aria-expanded="true"]').forEach(btn => {
      const panel = btn.nextElementSibling;
      panel.style.maxHeight = panel.scrollHeight + 'px';
      btn.querySelector('svg').style.transform = 'rotate(180deg)';
    });
  });
</script>


</section>  

  <!-- Portofolio -->
  

  <!-- CTA -->
 <section id="kontak" class="py-20 px-6 relative overflow-hidden">
  <!-- Background -->
  <div class="absolute inset-0 gradient-animate"></div>
  <div class="absolute inset-0 bg-black/60"></div>

  <div class="relative z-10 max-w-5xl mx-auto text-center text-white">
    <!-- Heading -->
    <h2 class="text-3xl md:text-4xl font-bold mb-4 fade-in">Siap Memulai Proyekmu?</h2>
    <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto fade-in">
      Hubungi kami sekarang dan bawa brand kamu ke level selanjutnya.
    </p>
    <br>

    <!-- CTA Buttons -->
    <div class="flex flex-col sm:flex-row justify-center gap-4 mb-6 fade-in">
      <a href="https://wa.me/6285135935789" target="_blank" 
         class="flex items-center justify-center gap-2 px-6 py-3 rounded-full font-semibold bg-white text-indigo-600 shadow-md hover:shadow-lg transition">
        <i class="fab fa-whatsapp text-xl"></i> Hubungi via WhatsApp
      </a>
      <a href="mailto:krevocreativeagency@gmail.com" 
         class="flex items-center justify-center gap-2 px-6 py-3 rounded-full font-semibold border-2 border-white text-white hover:bg-white/10 transition">
        <i class="fas fa-envelope"></i> Kirim Email
      </a>
    </div>

    <!-- Contact Cards -->
    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
      
      <!-- Alamat -->
    

      <!-- WhatsApp -->
    

      <!-- Email -->
      
    </div>
  </div>
</section>



  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="text-2xl font-bold mb-4 gradient-text">KREVO</div>
          <p class="text-gray-400 mb-4">Solusi kreatif untuk desain dan produk digital yang inovatif.</p>
          <div class="flex space-x-4">
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-instagram text-xl"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-facebook text-xl"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-twitter text-xl"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition">
              <i class="fab fa-linkedin text-xl"></i>
            </a>
          </div>
        </div>
        
        <div>
          <h3 class="text-lg font-semibold mb-4">Layanan</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-gray-400 hover:text-white transition">Desain Grafis</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Website & UI/UX</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Produk Digital</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="text-lg font-semibold mb-4">Perusahaan</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-gray-400 hover:text-white transition">Tentang Kami</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Tim Kami</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Karir</a></li>
            <li><a href="{{ route('admin.index') }}" class="text-gray-400 hover:text-white transition">Dashboard</a></li>
          </ul>
        </div>
        
        <div>
          <h3 class="text-lg font-semibold mb-4">Kontak</h3>
          <ul class="space-y-2 text-gray-400">
            <li class="flex items-start">
              <i class="fas fa-map-marker-alt mt-1 mr-2"></i>
              <span>Dusun Karang Talun, Rakitan, Kec. Madukara, Kab. Banjarnegara, Jawa </span>
            </li>
            <li class="flex items-center">
              <i class="fas fa-phone-alt mr-2"></i>
              <span>+62 851-3593-5789</span>
            </li>
            <li class="flex items-center">
              <i class="fas fa-envelope mr-2"></i>
              <span>info@krevo.com</span>
            </li>
          </ul>
        </div>
      </div>
      
      <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
        <p>&copy; 2025 KREVO. All rights reserved.</p>
      </div>
    </div>
  </footer>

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
</body>
</html>