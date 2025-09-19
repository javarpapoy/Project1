<?php
// Securely start a new session or resume an existing one
session_start();
session_regenerate_id(true);
include_once('track-visitor.php');

// Production environment security: Disable error reporting
// For development, you can set this to E_ALL to see errors.
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// This line should point to your database configuration file
// Ensure this file is outside the public web directory for security
include('includes/config.php'); 
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Bali Storage Luggage & Bags 24-Hours</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- SEO & Social Media Meta Tags -->
  <meta name="description" content="Safe, affordable, and hassle-free luggage and bag storage service in Bali. Available 24/7 near the airport with on-site guards and air-conditioned rooms.">
  <meta name="keywords" content="bali luggage storage, luggage storage bali, baggage storage near ngurah rai airport, 24 hour bali lockers, kuta">
  <meta property="og:title" content="Bali Storage 24-Hours">
  <meta property="og:description" content="Safe, affordable, and hassle-free. The best luggage storage solution in Bali.">
  <meta property="og:image" content="images/toko.jpg"> <!-- Replace with a relevant image URL -->
  <meta property="og:url" content="https://balistorage24hours.com">
  <meta name="twitter:card" content="summary_large_image">
  <!-- Favicon -->
  <link rel="icon" href="images/logo.png">
  <!-- Schema Markup for Local SEO -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Bali Storage Luggage & Bags 24-Hours",
      "image": "images/toko.jpg",
      "url": "https://balistorage24hours.com",
      "telephone": "+62 82339813842",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Jl. Kubu Anyar No. 1",
        "addressLocality": "Kuta",
        "addressRegion": "Badung",
        "addressCountry": "ID",
        "postalCode": "80361"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "00:00",
        "closes": "23:59"
      },
      "priceRange": "Rp50.000-100.000",
      "serviceType": "Luggage Storage Service"
    }
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Owl Carousel for Gallery -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
  
  <!-- Fancybox for Gallery Popup -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
  
  <!-- AOS (Animate On Scroll) Library -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Icons (Bootstrap Icons) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <script>
    // Custom Configuration for Tailwind CSS
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            'sans': ['Inter', 'sans-serif'],
            'display': ['Poppins', 'sans-serif'],
          },
          colors: {
            primary: '#0D3B66',
            secondary: '#145DA0',
            accent: '#F9A826',
            light: '#F7F9FB',
          }
        }
      }
    }
  </script>
  
  <style>
    /* Custom CSS for additional effects */
    .hero-bg {
        background-image: linear-gradient(to right, rgba(245, 247, 250, 0.9), rgba(245, 247, 250, 0.7)), url('https://placehold.co/1920x1080/e2e8f0/adb5bd?);
        background-size: cover;
        background-position: center;
    }
    .owl-carousel .item {
        transition: transform 0.3s ease;
    }
    .owl-carousel .item:hover {
        transform: scale(1.05);
    }
    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    }
    .fancybox-caption {
        text-align: center;
    }
    
    /* Animation for Floating Action Button */
    @keyframes fadeInFromBottom {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .whatsapp-fab {
        animation: fadeInFromBottom 0.5s ease-out 0.8s 1 forwards;
        opacity: 0; /* Initially hidden */
    }

    /* Style for the 3D map canvas */
    #map3d-container {
      width: 100%;
      height: 100%;
      position: relative;
    }

    #map3d-tooltip {
      position: absolute;
      background: rgba(0, 0, 0, 0.7);
      color: white;
      padding: 8px 12px;
      border-radius: 8px;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.2s ease-in-out;
      transform: translate(-50%, -100%);
      top: 0;
      left: 0;
    }
  </style>
</head>

<body class="bg-light font-sans antialiased">


   <!-- Floating Action Button -->
  <div class="fixed bottom-6 right-6 z-50">
    <a href="https://wa.link/7ueot3" target="_blank" class="bg-green-500 text-white w-16 h-16 md:w-auto md:px-5 md:py-3 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition-all duration-300 transform hover:scale-105">
      <i class="bi bi-whatsapp text-3xl md:text-2xl md:mr-3"></i>
      <span class="hidden md:inline font-semibold text-lg">WhatsApp</span>
    </a>
  </div>

  <div class="site-wrapper">
 <!-- Header/Navbar -->
    <header class="bg-white/80 backdrop-blur-lg sticky top-0 z-40 shadow-sm">
      <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
           <a href="#" class="flex items-center text-2xl font-bold text-primary font-display">
            <img src="images/logo.png" alt="Bali Storage 24 Hours Logo" class="w-8 h-8 mr-2 rounded-full">
            Bali Storage 24 Hours
          </a>
          <nav class="hidden md:flex items-center space-x-8">
            <a href="#features" class="text-gray-600 hover:text-secondary transition">Features</a>
            <a href="#how-it-works" class="text-gray-600 hover:text-secondary transition">How It Works</a>
            <a href="#gallery" class="text-gray-600 hover:text-secondary transition">Gallery</a>
            <a href="#contact" class="text-gray-600 hover:text-secondary transition">Contact</a>
          </nav>
          <a href="https://wa.link/7ueot3" target="_blank" class="hidden md:inline-block bg-accent text-primary font-bold py-2 px-6 rounded-lg hover:bg-opacity-90 transition shadow-md">Book Now</a>
          <button id="mobile-menu-button" class="md:hidden text-3xl z-50">
            <i class="bi bi-list"></i>
            <i class="bi bi-x hidden"></i>
          </button>
        </div>
      </div>
    </header>
    
    <!-- Mobile Menu (Fullscreen Overlay) -->
    <div id="mobile-menu" class="hidden md:hidden fixed inset-0 bg-white z-30 flex items-center justify-center">
        <nav class="flex flex-col items-center text-center space-y-8">
            <a href="#features" class="text-2xl text-gray-600 hover:text-secondary transition">Features</a>
            <a href="#how-it-works" class="text-2xl text-gray-600 hover:text-secondary transition">How It Works</a>
            <a href="#gallery" class="text-2xl text-gray-600 hover:text-secondary transition">Gallery</a>
            <a href="#contact" class="text-2xl text-gray-600 hover:text-secondary transition">Contact</a>
            <a href="https://wa.link/7ueot3" target="_blank" class="mt-8 bg-accent text-primary font-bold py-3 px-8 rounded-lg hover:bg-opacity-90 transition shadow-md">Book Now</a>
        </nav>
    </div>

    <!-- Hero Section -->
    <section id="hero" class="hero-bg py-20 md:py-32">
      <div class="container mx-auto px-6 text-center md:text-left">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div data-aos="fade-right">
            <h1 class="text-4xl md:text-6xl font-extrabold text-primary font-display leading-tight mb-4">
              Welcome to Bali Storage 24 Hours!
            </h1>
            <p class="text-lg text-gray-700 mb-8 max-w-xl mx-auto md:mx-0">
              Bali storage luggage & bags. Safe, affordable, and hassle-free luggage storage options near Bali Airport, available 24/7 with on-site security and climate-controlled rooms.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
              <a href="#contact" class="bg-secondary text-white font-bold py-4 px-8 rounded-lg text-lg hover:bg-primary transition shadow-xl">View Location & Map</a>
            </div>
          </div>
          <div data-aos="fade-left" data-aos-delay="200">
            <img src="images/toko.jpg" class="rounded-2xl shadow-2xl mx-auto" alt="Bali Luggage Storage Illustration">
          </div>
        </div>
      </div>
    </section>
    
    <!-- Bagian Pemisah -->
    <div class="h-16 bg-white transform -skew-y-1 md:h-20"></div>

     <!-- Features Section -->
    <section id="features" class="py-20 bg-light">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
          <h2 class="text-4xl font-bold text-primary font-display">Why Choose Us?</h2>
          <p class="text-gray-600 mt-2 text-lg">The advantages of our service that make your journey more comfortable.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-y-12 gap-x-8">
          <?php
            $features = [
              ["icon" => "bi-shield-check", "title" => "24/7 Security", "text" => "Guards are always on standby and monitored by CCTV for maximum security."],
              ["icon" => "bi-thermometer-half", "title" => "Air-Conditioned Room", "text" => "Keeps electronics and sensitive items in perfect condition."],
              ["icon" => "bi-geo-alt-fill", "title" => "Near the Airport", "text" => "Strategic location just a few minutes from Ngurah Rai Airport."],
              ["icon" => "bi-tag-fill", "title" => "Affordable Prices", "text" => "Competitive rates with no hidden fees. Best quality, honest prices."],
              ["icon" => "bi-calendar2-check", "title" => "Flexible Booking", "text" => "Book anytime according to your schedule, whether daily or weekly. 24/7 "],
              ["icon" => "bi-truck", "title" => "Pickup & Delivery Service", "text" => "We provide a pickup and delivery service for your convenience."]
            ];
            $delay = 0;
            foreach ($features as $feature) {
              echo '<div class="text-center" data-aos="fade-up" data-aos-delay="'.$delay.'">
                      <div class="text-secondary bg-secondary/10 w-24 h-24 rounded-full flex items-center justify-center mb-6 mx-auto transition-all duration-300 hover:bg-accent hover:text-white transform hover:scale-110">
                        <i class="'.$feature['icon'].' text-5xl"></i>
                      </div>
                      <h3 class="text-xl font-bold text-primary mb-2">'.$feature['title'].'</h3>
                      <p class="text-gray-600 px-4">'.$feature['text'].'</p>
                    </div>';
              $delay += 100;
            }
          ?>
        </div>
      </div>
    </section>

    <!-- Bagian Pemisah -->
    <div class="h-16 bg-light transform skew-y-1 md:h-20"></div>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-4xl font-bold text-primary font-display">Just 3 Easy Steps</h2>
                <p class="text-gray-600 mt-2 text-lg">A quick and efficient storage process.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <!-- Step 1 -->
                <div class="relative px-4" data-aos="fade-up">
                    <div class="absolute top-12 left-1/2 w-full border-t-4 border-dashed border-gray-300 hidden md:block"></div>
                    <div class="relative bg-light p-6 rounded-full border-4 border-white w-24 h-24 flex items-center justify-center mx-auto shadow-lg">
                        <i class="bi bi-telephone-inbound-fill text-4xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mt-6 mb-2">Contact & Book</h3>
                    <p class="text-gray-600">Contact us via WhatsApp or phone to book your storage slot.</p>
                </div>
                <!-- Step 2 -->
                <div class="relative px-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute top-12 left-1/2 w-full border-t-4 border-dashed border-gray-300 hidden md:block"></div>
                    <div class="relative bg-light p-6 rounded-full border-4 border-white w-24 h-24 flex items-center justify-center mx-auto shadow-lg">
                        <i class="bi bi-box-arrow-in-down text-4xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mt-6 mb-2">Drop Off Your Items</h3>
                    <p class="text-gray-600">Come to our easily accessible location or use our pickup service.</p>
                </div>
                <!-- Step 3 -->
                <div class="relative" data-aos="fade-up" data-aos-delay="400">
                    <div class="relative bg-light p-6 rounded-full border-4 border-white w-24 h-24 flex items-center justify-center mx-auto shadow-lg">
                       <i class="bi bi-airplane-fill text-4xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mt-6 mb-2">Enjoy Your Vacation</h3>
                    <p class="text-gray-600">Explore Bali with peace of mind. Pick up your items whenever you're ready.</p>
                </div>
            </div>
        </div>
        
        
    </section>

    <!-- Bagian Pemisah -->
    <div class="h-16 bg-white transform -skew-y-1 md:h-20"></div>

    <!-- Customer Gallery -->
    <section id="gallery" class="py-20 bg-light">
      <div class="container mx-auto px-6">
        <div class="text-center mb-12" data-aos="fade-up">
          <h2 class="text-4xl font-bold text-primary font-display">Our Happy Customers</h2>
          <p class="text-gray-600 mt-2 text-lg">Precious moments from customers who have trusted us.</p>
        </div>
        <div class="owl-carousel owl-theme" data-aos="fade-up">
          <?php
            // Anda harus memastikan variabel $con terhubung ke database
            // Example connection: $con = new mysqli("localhost", "user", "password", "database");
            if (isset($con)) {
                // Good practice: Use prepared statements to prevent SQL injection
                $stmt = $con->prepare("SELECT Image FROM tblboat ORDER BY RAND()");
                $stmt->execute();
                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) {
                    // Sanitize output to prevent XSS (Cross-Site Scripting)
                    $imageFile = htmlspecialchars($row['Image']);
                    $imagePath = "admin/images/" . $imageFile;
                    // Fallback for image not found
                    $imageURL = file_exists($imagePath) ? $imagePath : "https://placehold.co/600x400/cccccc/333333?text=Gambar+Placeholder";
                 echo '<div class="item">
                            <a href="' . $imageURL . '" data-fancybox="gallery" data-caption="Happy Customer">
                                <img loading="lazy" src="' . $imageURL . '" class="h-64 w-full object-cover" alt="Satisfied customer photo">
                            </a>
                          </div>';
                }
            } else {
                // Display placeholder data if DB connection is absent
                $placeholderURL = "https://placehold.co/600x400/cccccc/333333?text=Gambar+Placeholder";
                for ($i = 1; $i <= 6; $i++) {
                   echo '<div class="item">
                            <a href="' . $placeholderURL . '" data-fancybox="gallery" data-caption="Happy Customer ' . $i . '">
                                <img loading="lazy" src="' . $placeholderURL . '" class="h-64 w-full object-cover" alt="Customer photo placeholder">
                            </a>
                          </div>';
                }
            }
          ?>
        </div>
      </div>
    </section>

    <!-- Bagian Pemisah -->
    <div class="h-16 bg-light transform skew-y-1 md:h-20"></div>

    <!-- Contact & Map Section -->
    <section id="contact" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <h2 class="text-4xl font-bold text-primary font-display mb-4">Visit Us</h2>
                    <p class="text-gray-600 mb-6 text-lg">We are ready to serve you 24 hours a day. Feel free to contact us or visit our location directly.</p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <i class="bi bi-geo-alt-fill text-2xl text-secondary mt-1"></i>
                            <div>
                                <h4 class="font-bold text-primary">Address</h4>
                                <p class="text-gray-600">Jl. Kubu Anyar No. 1 Kuta, Kec. Kuta, Badung, Bali, Indonesia 80361</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="bi bi-telephone-fill text-2xl text-secondary mt-1"></i>
                            <div>
                                <h4 class="font-bold text-primary">Phone / WhatsApp</h4>
                                <a href="https://wa.link/7ueot3" target="_blank" class="text-gray-600 hover:text-green-500 transition-colors">+62 82339813842</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="bi bi-instagram text-2xl text-secondary mt-1"></i>
                            <div>
                                <h4 class="font-bold text-primary">Instagram</h4>
                                <a href="https://www.instagram.com/bali24hoursluggagestorage_/" target="_blank" class="text-gray-600 hover:text-pink-500 transition-colors">@bali24hoursluggagestorage_</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div data-aos="fade-left" data-aos-delay="200" class="h-96 lg:h-full rounded-2xl shadow-2xl overflow-hidden">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d492.94086895660683!2d115.1686009837187!3d-8.736387343169474!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd24500384aef1f%3A0xed4ca3bc1900ae7!2sADI%20TAILOR%20Make%20%26%20Service%20All%20Kind%20Of%20Clothes!5e0!3m2!1sen!2sid!4v1745630160280!5m2!1sen!2sid"  
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white">
      <div class="container mx-auto px-6 py-8 text-center">
        <p>&copy; <?php echo date("Y"); ?> Bali Storage 24-Hours. All Rights Reserved.</p>
      </div>
    </footer>
  </div>

  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Inisialisasi AOS
      AOS.init({
        duration: 800,
        once: true
      });

      // Inisialisasi Owl Carousel
      const owlCarousel = $(".owl-carousel");
      if (owlCarousel.length) {
          owlCarousel.owlCarousel({
              loop: true,
              margin: 20,
              nav: false,
              dots: true,
              autoplay: true,
              autoplayTimeout: 4000,
              autoplayHoverPause: true,
              responsive: {
                0: { items: 1 },
                640: { items: 2 },
                1024: { items: 3 }
              }
          });
      }

      // Inisialisasi Fancybox
      $('[data-fancybox="gallery"]').fancybox({
        buttons: [
            "thumbs",
            "close"
        ],
        loop: true,
        infobar: true,
        // Konfigurasi untuk tampilan mobile
        mobile : {
        buttons : [
          "thumbs",
          "close"
        ]
      }
      });
      
      // Smooth scroll untuk tautan navigasi
      const navLinks = document.querySelectorAll('a[href^="#"]');
      navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          const targetId = this.getAttribute('href').substring(1);
          const targetElement = document.getElementById(targetId);
          if (targetElement) {
            const headerOffset = 80;
            const elementPosition = targetElement.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({
              top: offsetPosition,
              behavior: 'smooth'
            });
          }
        });
      });

      // Toggle menu mobile
      const mobileMenuButton = document.getElementById('mobile-menu-button');
      const mobileMenu = document.getElementById('mobile-menu');
      const listIcon = mobileMenuButton.querySelector('.bi-list');
      const xIcon = mobileMenuButton.querySelector('.bi-x');
      const body = document.body;

      mobileMenuButton.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
        listIcon.classList.toggle('hidden');
        xIcon.classList.toggle('hidden');
        body.classList.toggle('overflow-hidden');
      });

      // Tutup menu mobile saat tautan diklik
      const mobileMenuLinks = mobileMenu.querySelectorAll('a');
      mobileMenuLinks.forEach(link => {
        link.addEventListener('click', function() {
          mobileMenu.classList.add('hidden');
          listIcon.classList.remove('hidden');
          xIcon.classList.add('hidden');
          body.classList.remove('overflow-hidden');
        });
      });
    });
  </script>
</body>
</html>
