<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Meri Dukan | Smart Local Commerce & Logistics</title>
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <link rel="icon" type="image/x-icon" href="{{ asset('images/hero-mobile.png') }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Plus+Jakarta+Sans:wght@100..900&display=swap" rel="stylesheet"/>
        <style>
                .material-symbols-outlined {
                    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
                }
                .glass-card {
                    background: rgba(255, 255, 255, 0.7);
                    backdrop-filter: blur(12px);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    box-shadow: 0 4px 20px rgba(31, 41, 55, 0.05);
                }
                .glass-card:hover {
                    box-shadow: 0 12px 32px rgba(31, 41, 55, 0.12);
                    transform: translateY(-4px);
                    transition: all 0.3s ease;
                }
                .premium-gradient {
                    background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%);
                }
                @keyframes float {
                    0% { transform: translateY(0px); }
                    50% { transform: translateY(-10px); }
                    100% { transform: translateY(0px); }
                }
                .animate-float {
                    animation: float 4s ease-in-out infinite;
                }
                .step-line::before {
                    content: '';
                    position: absolute;
                    left: 50%;
                    top: 0;
                    bottom: 0;
                    width: 2px;
                    background: repeating-linear-gradient(to bottom, #a04100 0, #a04100 4px, transparent 4px, transparent 8px);
                }
        </style>
        <script id="tailwind-config">
                tailwind.config = {
                  darkMode: "class",
                  theme: {
                    extend: {
                      "colors": {
                              "inverse-on-surface": "#ffede6",
                              "outline": "#8e7164",
                              "on-primary-fixed": "#351000",
                              "on-tertiary-fixed": "#001d35",
                              "on-tertiary-container": "#003357",
                              "primary-container": "#ff6b00",
                              "inverse-primary": "#ffb693",
                              "secondary": "#5d5f5f",
                              "on-tertiary": "#ffffff",
                              "secondary-fixed-dim": "#c6c6c7",
                              "inverse-surface": "#3d2d26",
                              "secondary-fixed": "#e2e2e2",
                              "outline-variant": "#e2bfb0",
                              "on-primary": "#ffffff",
                              "surface": "#fff8f6",
                              "tertiary": "#0062a1",
                              "error": "#ba1a1a",
                              "tertiary-fixed-dim": "#9ccaff",
                              "on-tertiary-fixed-variant": "#00497b",
                              "surface-tint": "#a04100",
                              "on-secondary-fixed-variant": "#454747",
                              "surface-container-high": "#fee3d8",
                              "secondary-container": "#dfe0e0",
                              "primary-fixed": "#ffdbcc",
                              "on-error": "#ffffff",
                              "on-background": "#261812",
                              "tertiary-container": "#059eff",
                              "error-container": "#ffdad6",
                              "tertiary-fixed": "#d0e4ff",
                              "on-surface": "#261812",
                              "on-secondary-container": "#616363",
                              "on-error-container": "#93000a",
                              "surface-variant": "#f8ddd2",
                              "surface-container-low": "#fff1eb",
                              "primary-fixed-dim": "#ffb693",
                              "on-secondary-fixed": "#1a1c1c",
                              "background": "#fff8f6",
                              "on-surface-variant": "#5a4136",
                              "surface-container-highest": "#f8ddd2",
                              "on-secondary": "#ffffff",
                              "primary": "#a04100",
                              "surface-container-lowest": "#ffffff",
                              "on-primary-fixed-variant": "#7a3000",
                              "surface-container": "#ffeae1",
                              "on-primary-container": "#572000",
                              "surface-dim": "#efd5ca",
                              "surface-bright": "#fff8f6"
                      },
                      "borderRadius": {
                              "DEFAULT": "0.25rem",
                              "lg": "0.5rem",
                              "xl": "0.75rem",
                              "full": "9999px"
                      },
                      "spacing": {
                              "sm": "12px",
                              "gutter": "24px",
                              "margin-mobile": "16px",
                              "lg": "40px",
                              "xs": "4px",
                              "xl": "64px",
                              "md": "24px",
                              "container-max": "1280px",
                              "base": "8px"
                      },
                      "fontFamily": {
                              "headline-lg-mobile": ["Plus Jakarta Sans"],
                              "label-md": ["Inter"],
                              "headline-md": ["Plus Jakarta Sans"],
                              "body-md": ["Inter"],
                              "display-lg": ["Plus Jakarta Sans"],
                              "display-sm": ["Plus Jakarta Sans"],
                              "caption": ["Inter"],
                              "body-lg": ["Inter"],
                              "headline-lg": ["Plus Jakarta Sans"]
                      },
                      "fontSize": {
                              "headline-lg-mobile": ["20px", {"lineHeight": "1.3", "fontWeight": "700"}],
                              "label-md": ["14px", {"lineHeight": "1.2", "letterSpacing": "0.05em", "fontWeight": "600"}],
                              "headline-md": ["20px", {"lineHeight": "1.4", "fontWeight": "600"}],
                              "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                              "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                              "display-sm": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                              "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "500"}],
                              "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                              "headline-lg": ["24px", {"lineHeight": "1.3", "fontWeight": "700"}]
                      }
                    },
                  },
                }
            </script>
        <style>
            body {
              min-height: max(884px, 100dvh);
            overflow-x:hidden;
            }
            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(25px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .animate-fade-up {
                animation: fadeUp 0.8s ease forwards;
            }
          </style>
    </head>
    <body class="bg-background text-on-surface font-body-md overflow-x-hidden">
        <!-- Sticky Navbar -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-surface/80 dark:bg-surface-container/80 backdrop-blur-xl border-b border-white/20 shadow-sm transition-all duration-300">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter flex items-center justify-between h-20">
                <div class="flex items-center gap-2">
                    <!--<span class="material-symbols-outlined text-primary text-3xl" data-icon="storefront">storefront</span>-->
                    <img src="{{ asset('images/hero-mobile.png') }}"  width='50' height=50>
                    <span class="text-headline-lg font-headline-lg font-extrabold text-primary tracking-tight">Meri Dukan</span>
                </div>
                <div class="hidden md:flex items-center gap-md">
                    <a class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-300" href="#features">Features</a>
                    <a class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-300" href="#how-it-works">How It Works</a>
                    <a class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-300" href="#shopkeepers">For Shopkeepers</a>
                    <a class="px-gutter py-2 bg-primary text-on-primary rounded-full font-bold hover:scale-105 active:scale-95 transition-transform" href="#download">Get Started</a>
                </div>
                <button class="md:hidden text-on-surface"  id="mobileMenuBtn"> 
                    <span class="material-symbols-outlined" data-icon="menu">menu</span>
                </button>
            </div>
        </nav>
        <!--mobile menu-->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t shadow-lg">

            <div class="flex flex-col p-5 space-y-4">
        
                <a href="#home">Home</a>
        
                <a href="#features">Features</a>
        
                <a href="#how-it-works">How It Works</a>
        
                <a href="#features">Customers</a>
        
                <a href="#shopkeepers">Shopkeepers</a>
        
                <a href="#faq">FAQ</a>
        
                <a href="#contact">Contact</a>
        
                <!--<button class="btn-primary w-full">-->
                <!--    Download App-->
                <!--</button>-->
        
            </div>
        </div>