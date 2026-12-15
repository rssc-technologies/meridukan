@extends('layout.main')
@section('content')
    
        <!-- Hero Section -->
        <section  id="home" class="relative pt-32 pb-xl overflow-hidden">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-xl items-center">
                    <div>
                        <h1 class="font-display-lg text-display-lg text-on-surface mb-gutter">
                        Connect with Nearby Shops & <span class="text-primary">Order Smartly</span>
                        </h1>
                        <p class="font-body-lg text-body-lg text-on-surface-variant mb-xl max-w-lg">
                        Tired of multiple calls? Just send your grocery list and receive real-time quotations from all local shopkeepers. Compare, pick, and get it delivered.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <button class="px-xl py-4 premium-gradient text-on-primary rounded-xl font-bold flex items-center justify-center gap-2 hover:scale-105 transition-transform shadow-lg">
                                    <span class="material-symbols-outlined" data-icon="download">download</span>
                                Download App
                            </button>
                            <button class="px-xl py-4 border-2 border-primary text-primary rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-primary/5 transition-colors">
                                <span class="material-symbols-outlined" data-icon="store">store</span>
                                Register Shop
                            </button>
                        </div>
                    </div>
                    <div class="relative">
                        <!-- Floating Cards Container -->
                        <div class="relative z-10 mx-auto w-[280px] sm:w-[320px] md:w-full max-w-md">
                            <img alt="Mobile App Interface"class="w-full h-auto rounded-3xl shadow-2xl border-4 md:border-8 border-white" data-alt="A high-end smartphone display showing a clean and modern retail application interface with vibrant orange accents. The screen features a search bar, categories like 'Fresh Produce' and 'Bakery', and a prominent 'Send List' button. The phone is held by a hand against a soft-focus background of a contemporary neighborhood grocery store with warm, natural lighting." src="{{ asset('images/hero.png') }}"/>
                                <!-- Floating Glass Cards -->
                                <div class="absolute md:-top-10 md:-right-10 top-2 right-2 glass-card p-3 md:p-4 rounded-xl flex items-center gap-2 md:gap-3 animate-float max-w-[180px]">
                                    <div class="bg-green-100 p-2 rounded-full text-green-600">
                                        <span class="material-symbols-outlined" data-icon="check_circle">check_circle</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-on-surface">Order Confirmed</p>
                                        <p class="text-[9px] md:text-[10px] text-on-surface-variant">Arriving in 15 mins</p>
                                    </div>
                                </div>
                                <div class="absolute md:top-1/2 md:-left-20 top-[55%] left-2 glass-card p-3 md:p-4 rounded-xl flex items-center gap-2 md:gap-3 animate-float max-w-[180px]" style="animation-delay: 1s">
                                    <div class="bg-orange-100 p-2 rounded-full text-primary">
                                        <span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                                    </div>
                                    <div>
                                        <p class="text-[11px] md:text-xs font-bold text-on-surface">Invoice Generated</p>
                                        <p class="text-[9px] md:text-[10px] text-on-surface-variant">Best price from Store A</p>
                                    </div>
                                </div>
                                <div class="absolute md:-bottom-5 md:-right-5 bottom-2 right-2 glass-card p-3 md:p-4 rounded-xl flex items-center gap-2 md:gap-3 animate-float max-w-[180px]" style="animation-delay: 2s">
                                    <div class="bg-blue-100 p-2 rounded-full text-blue-600">
                                        <span class="material-symbols-outlined" data-icon="local_shipping">local_shipping</span>
                                    </div>
                                <div>
                                    <p class="text-[11px] md:text-xs font-bold text-on-surface">Fast Delivery</p>
                                    <p class="text-[9px] md:text-[10px] text-on-surface-variant">Assigned to Runner #42</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Problem Section -->
        <section class="bg-surface-container py-8 md:py-xl">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div class="text-center mb-6 md:mb-xl">
                    <h2 class="font-display-sm text-display-sm mb-4">Old Ways Are Slow & Frustrating</h2>
                    <div class="w-20 h-1 bg-primary mx-auto"></div>
                </div>
                <div  class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-gutter">
                    <div  class="bg-white p-4 md:p-gutter rounded-3xl border border-red-100">
                        <h3 class="font-headline-lg text-red-600 flex items-center gap-2 mb-4 md:mb-gutter">
                            <span class="material-symbols-outlined" data-icon="person_off">person_off</span>
                            For Customers
                        </h3>
                        <ul  class="space-y-3 md:space-y-4">
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500" data-icon="cancel">cancel</span>
                                <span class="text-on-surface-variant">Price uncertainty across different shops.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500" data-icon="cancel">cancel</span>
                                <span class="text-on-surface-variant">Time wasted visiting multiple stores to find stock.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500" data-icon="cancel">cancel</span>
                                <span class="text-on-surface-variant">No tracking of monthly grocery expenses.</span>
                            </li>
                        </ul>
                    </div>
                    <div  class="bg-white p-4 md:p-gutter rounded-3xl border border-red-100">
                        <h3 class="font-headline-lg text-red-600 flex items-center gap-2 mb-4 md:mb-gutter">
                            <span class="material-symbols-outlined" data-icon="storefront">storefront</span>
                            For Shopkeepers
                        </h3>
                        <ul  class="space-y-3 md:space-y-4">
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500" data-icon="cancel">cancel</span>
                                <span class="text-on-surface-variant">Manual calculation of scribbled paper lists.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500" data-icon="cancel">cancel</span>
                                <span class="text-on-surface-variant">Losing customers due to slow responses.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500" data-icon="cancel">cancel</span>
                                <span class="text-on-surface-variant">Zero visibility into competitor pricing.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- Solution Section -->
        <section class="py-xl">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div  class="bg-primary-container/10 p-4 md:p-xl rounded-[40px] flex flex-row md:flex-row items-center gap-4 md:gap-xl">
                    <div class="w-1/2 md:w-1/2">
                        <span class="bg-primary-container text-on-primary-container px-4 py-1 rounded-full text-[11px] md:text-xs font-bold mb-4 inline-block uppercase tracking-widest">Our Solution</span>
                        <h2 class="font-display-sm text-display-sm text-on-surface mb-gutter leading-tight">Empowering Bharat with Smart Logistics</h2>
                        <p class="text-body-lg text-on-surface-variant mb-gutter">
                            Meri Dukan isn't just an app; it's a bridge. We digitize the traditional "Parchi" (list) and turn it into a competitive marketplace for your neighborhood.
                        </p>
                        <div class="grid grid-cols-2 gap-gutter">
                            <div>
                                <p class="text-display-sm font-bold text-primary">0%</p>
                                <p class="text-caption text-on-surface-variant">Commission on Orders</p>
                            </div>
                            <div>
                                <p class="text-display-sm font-bold text-primary">10x</p>
                                <p class="text-caption text-on-surface-variant">Faster Processing</p>
                            </div>
                        </div>
                    </div>
                    <div class="w-1/2 md:w-1/2">
                        <img alt="Shopkeeper using app" class="rounded-3xl shadow-xl" data-alt="A portrait of a cheerful, middle-aged Indian shopkeeper wearing a casual shirt, proudly showing a tablet screen displaying the Meri Dukan merchant dashboard. The background shows a well-stocked, colorful local grocery store with warm overhead lighting. The image style is bright, professional, and optimistic, capturing a successful transition to digital commerce." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBQHSJNW2Qofunk2TxoVftuuDAsJdBFAlNfKsBgwDqzeHURuVMFZnvEr9yX2eCRv2oLNzfCwzZFJqTp_5PYqufXmxv1JvouAy_5dQvDsFd8yHla-TJKl4B7a0HQF4FfOlrLx-djlHTR1Ezz5jyaaNuEDSXNs_ERdPQg2hp5AgKO32wZwICvprgK2pSOnWebwnH_sHpcaouaeXvbT1wG8PWAqCDgHjTa6YWBIi4Qzpt7MwDmoyvUB9QH__KxqtGGPfE3CSYKl4kPho8"/>
                    </div>
                </div>
            </div>
        </section>
        <!-- How It Works (Timeline) -->
        <section  class="py-xl bg-surface" id="how-it-works">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div class="text-center mb-6 md:mb-xl">
                    <h2 class="font-display-sm text-display-sm mb-4">6 Simple Steps to Order</h2>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-6 gap-6 md:gap-4">
                    <!-- Step 1 -->
                    <div class="text-center group">
                        <div class="w-14 h-14 md:w-16 md:h-16 premium-gradient text-white rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined" data-icon="location_on">location_on</span>
                        </div>
                        <h4 class="font-bold text-sm mb-1">1. Connect</h4>
                        <p class="text-xs text-on-surface-variant">Find shops within 2km.</p>
                    </div>
                    <!-- Step 2 -->
                    <div class="text-center group">
                        <div class="w-14 h-14 md:w-16 md:h-16 premium-gradient text-white rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined" data-icon="chat">chat</span>
                        </div>
                        <h4 class="font-bold text-sm mb-1">2. AI Parchi</h4>
                        <p class="text-xs text-on-surface-variant">Type or Snap your list.</p>
                    </div>
                    <!-- Step 3 -->
                    <div class="text-center group">
                        <div class="w-14 h-14 md:w-16 md:h-16 premium-gradient text-white rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined" data-icon="picture_as_pdf">picture_as_pdf</span>
                        </div>
                        <h4 class="font-bold text-sm mb-1">3. Digitized</h4>
                        <p class="text-xs text-on-surface-variant">Auto-converted to PDF.</p>
                    </div>
                    <!-- Step 4 -->
                    <div class="text-center group">
                        <div class="w-14 h-14 md:w-16 md:h-16 premium-gradient text-white rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined" data-icon="send">send</span>
                        </div>
                        <h4 class="font-bold text-sm mb-1">4. Request</h4>
                        <p class="text-xs text-on-surface-variant">Sent to all local shops.</p>
                    </div>
                    <!-- Step 5 -->
                    <div class="text-center group">
                        <div class="w-14 h-14 md:w-16 md:h-16 premium-gradient text-white rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined" data-icon="request_quote">request_quote</span>
                        </div>
                        <h4 class="font-bold text-sm mb-1">5. Quotations</h4>
                        <p class="text-xs text-on-surface-variant">Get prices in minutes.</p>
                    </div>
                    <!-- Step 6 -->
                    <div class="text-center group">
                        <div class="w-14 h-14 md:w-16 md:h-16 premium-gradient text-white rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined" data-icon="payments">payments</span>
                        </div>
                        <h4 class="font-bold text-sm mb-1">6. Pay & Get</h4>
                        <p class="text-xs text-on-surface-variant">Secure pay & Delivery.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- AI Parchi Highlight -->
        <section class="py-xl bg-surface-container-low overflow-hidden">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-xl items-center">
                    <div class="relative">
                        <!-- Chat UI Mockup -->
                        <div class="bg-white rounded-[32px] p-gutter shadow-2xl border border-primary/10 max-w-sm mx-auto">
                            <div class="flex items-center gap-3 border-b pb-4 mb-gutter">
                                <div class="w-10 h-10 premium-gradient rounded-full flex items-center justify-center text-white">
                                    <span class="material-symbols-outlined" data-icon="smart_toy">smart_toy</span>
                                </div>
                                <div>
                                    <p class="font-bold text-sm">AI Assistant</p>
                                    <p class="text-[9px] md:text-[10px] text-green-500">Active now</p>
                                </div>
                            </div>
                            <div class="space-y-4 mb-xl">
                            <div class="bg-surface-variant p-3 rounded-2xl rounded-tl-none mr-8">
                                <p class="text-xs">Hi! Type your grocery list or upload a photo of your handwritten parchi.</p>
                            </div>
                            <div class="bg-primary text-on-primary p-3 rounded-2xl rounded-tr-none ml-8">
                                <p class="text-xs">Need 5kg Sugar, 2L Oil, 1kg Daal Arhar, and 1 Lux Soap.</p>
                            </div>
                            <div class="bg-surface-variant p-3 rounded-2xl rounded-tl-none mr-8">
                                <p class="text-xs font-bold text-primary mb-1">List Identified:</p>
                                <ul class="text-[9px] md:text-[10px] list-disc ml-4">
                                    <li>Sugar (5kg)</li>
                                    <li>Oil (2L)</li>
                                    <li>Daal Arhar (1kg)</li>
                                    <li>Lux Soap (1 unit)</li>
                                </ul>
                                <button class="mt-2 w-full py-2 bg-white text-primary text-[9px] md:text-[10px] font-bold rounded-lg border border-primary/20">Convert to PDF Request</button>
                            </div>
                        </div>
                            <div class="flex gap-2">
                                <div class="flex-1 bg-surface rounded-full px-4 py-2 text-[9px] md:text-[10px] border">Type here...</div>
                                <button class="w-10 h-10 premium-gradient rounded-full flex items-center justify-center text-white">
                                    <span class="material-symbols-outlined text-sm" data-icon="send">send</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-2xl md:text-display-sm font-display-sm mb-4 md:mb-gutter leading-tight">No More Manual Typing. Just Say It.</h2>
                        <p class="text-body-lg text-on-surface-variant mb-xl">  Our advanced AI understands Hinglish, shorthand, and even messy handwriting. Simply snap a photo or voice-type your list.  </p>
                        <div  class="space-y-3 md:space-y-4">
                            <div class="flex gap-4 p-4 glass-card rounded-2xl">
                                <span class="material-symbols-outlined text-primary" data-icon="photo_camera">photo_camera</span>
                                <p class="font-bold">OCR Magic: Scans handwritten notes instantly.</p>
                            </div>
                            <div class="flex gap-4 p-4 glass-card rounded-2xl">
                                <span class="material-symbols-outlined text-primary" data-icon="mic">mic</span>
                                <p class="font-bold">Voice Commerce: Order while you cook.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Feature Grid: Customers -->
        <section id="features" class="py-xl" id="customers">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div class="mb-xl">
                    <span class="text-primary font-bold tracking-widest uppercase text-xs">For Customers</span>
                    <h2 class="font-display-sm text-display-sm mt-2">The Ultimate Shopping Experience</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <div class="glass-card p-gutter rounded-3xl group">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-gutter group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined" data-icon="compare">compare</span>
                        </div>
                        <h3 class="font-headline-md mb-2">Compare Quotes</h3>
                        <p class="text-on-surface-variant text-sm">Receive multiple prices for your single list. Pick the shop that fits your budget.</p>
                    </div>
                    <div class="glass-card p-gutter rounded-3xl group">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-gutter group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined" data-icon="location_searching">location_searching</span>
                        </div>
                        <h3 class="font-headline-md mb-2">Live Tracking</h3>
                        <p class="text-on-surface-variant text-sm">Watch your order move from the store counter to your doorstep in real-time.</p>
                    </div>
                    <div class="glass-card p-gutter rounded-3xl group">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-gutter group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined" data-icon="history">history</span>
                       </div>
                        <h3 class="font-headline-md mb-2">Expense Insights</h3>
                        <p class="text-on-surface-variant text-sm">Beautiful charts showing your spending habits by category and store.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Feature Grid: Shopkeepers -->
        <section  id="shopkeepers" class="py-xl bg-surface-container-high" id="shops">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div class="mb-xl text-left">
                    <span class="text-tertiary font-bold tracking-widest uppercase text-xs">For Shopkeepers</span>
                    <h2 class="font-display-sm text-display-sm mt-2">Take Your Dukan Digital</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <div class="bg-white p-gutter rounded-3xl shadow-sm border border-white group">
                        <div class="w-12 h-12 bg-tertiary/10 text-tertiary rounded-xl flex items-center justify-center mb-gutter group-hover:bg-tertiary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined" data-icon="app_registration">app_registration</span>
                        </div>
                        <h3 class="font-headline-md mb-2">Quick Onboarding</h3>
                        <p class="text-on-surface-variant text-sm">Register your shop in under 2 minutes. No complex technical documents required.</p>
                    </div>
                    <div class="bg-white p-gutter rounded-3xl shadow-sm border border-white group">
                        <div class="w-12 h-12 bg-tertiary/10 text-tertiary rounded-xl flex items-center justify-center mb-gutter group-hover:bg-tertiary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined" data-icon="point_of_sale">point_of_sale</span>
                        </div>
                        <h3 class="font-headline-md mb-2">Auto-Quotation</h3>
                        <p class="text-on-surface-variant text-sm">Select items from the customer list, enter prices, and hit send. PDF is generated instantly.</p>
                    </div>
                    <div class="bg-white p-gutter rounded-3xl shadow-sm border border-white group">
                        <div class="w-12 h-12 bg-tertiary/10 text-tertiary rounded-xl flex items-center justify-center mb-gutter group-hover:bg-tertiary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                        </div>
                        <h3 class="font-headline-md mb-2">Inventory Logic</h3>
                        <p class="text-on-surface-variant text-sm">See which products are trending in your area and stock up accordingly.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Order Flow Visualization -->
        <section class="py-xl">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <h2 class="font-display-sm text-display-sm text-center mb-xl">Transparent Journey</h2>
                <div class="grid grid-cols-2 md:flex md:flex-row items-center justify-between gap-4 md:gap-gutter relative">
                    <div class="hidden md:block absolute top-1/2 left-0 right-0 h-0.5 bg-dashed border-t-2 border-dashed border-primary/30 -z-10"></div>
                    <div class="glass-card p-6 rounded-2xl text-center w-full md:w-48">
                        <span class="material-symbols-outlined text-primary mb-2" data-icon="person">person</span>
                        <p class="font-bold text-xs">Customer</p>
                        <p class="text-[9px] md:text-[10px] text-on-surface-variant">Sends List</p>
                    </div>
                    <span class="hidden md:inline-block material-symbols-outlined text-primary/50" data-icon="arrow_forward">     arrow_forward </span>
                    <div class="glass-card p-6 rounded-2xl text-center w-full md:w-48">
                        <span class="material-symbols-outlined text-primary mb-2" data-icon="hub">hub</span>
                        <p class="font-bold text-xs">Smart Engine</p>
                        <p class="text-[9px] md:text-[10px] text-on-surface-variant">Bidding starts</p>
                    </div>
                    <span class="hidden md:inline-block material-symbols-outlined text-primary/50" data-icon="arrow_forward">     arrow_forward </span>
                    <div class="glass-card p-6 rounded-2xl text-center w-full md:w-48">
                        <span class="material-symbols-outlined text-primary mb-2" data-icon="storefront">storefront</span>
                        <p class="font-bold text-xs">Shopkeeper</p>
                        <p class="text-[9px] md:text-[10px] text-on-surface-variant">Confirms & Packs</p>
                    </div>
                    <span class="hidden md:inline-block material-symbols-outlined text-primary/50" data-icon="arrow_forward">     arrow_forward </span>
                    <div class="glass-card p-6 rounded-2xl text-center w-full md:w-48">
                        <span class="material-symbols-outlined text-primary mb-2" data-icon="moped">moped</span>
                        <p class="font-bold text-xs">Delivery Partner</p>
                        <p class="text-[9px] md:text-[10px] text-on-surface-variant">Picks up & Drops</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Statistics -->
        <section class="py-xl bg-primary text-on-primary">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <div class="grid grid-cols-3 gap-2 md:gap-xl text-center">
                    <div>
                        <h3 class="text-2xl md:text-display-lg font-extrabold">1,000+</h3>
                        <p class="text-xs md:text-body-lg opacity-80">Local Shops Registered</p>
                    </div>
                    <div>
                    <h3 class="text-2xl md:text-display-lg font-extrabold">50k+</h3>
                        <p class="text-xs md:text-body-lg opacity-80">Happy Customers</p>
                    </div>
                    <div>
                        <h3 class="text-2xl md:text-display-lg font-extrabold">100k+</h3>
                        <p class="text-xs md:text-body-lg opacity-80">Orders Delivered</p>
                    </div>
                </div>
            </div>
        </section>
            <!-- Testimonials -->
        <section class="py-xl bg-surface-container-low">
            <div class="max-w-container-max mx-auto px-3 md:px-gutter">
                <h2 class="font-display-sm text-display-sm text-center mb-xl">Voices of Trust</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <!-- Testimonial 1 -->
                    <div class="bg-white p-6 rounded-3xl shadow-sm italic">
                        <div class="flex text-orange-400 mb-2">
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                        </div>
                        <p class="text-sm text-on-surface-variant mb-4">"I used to spend an hour every Sunday visiting three different shops. Now I just send my list on Meri Dukan and get the best prices sitting at home!"</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-surface-variant"></div>
                            <div>
                                <p class="font-bold text-xs">Priya Sharma</p>
                                <p class="text-[9px] md:text-[10px] text-on-surface-variant">Homemaker, Delhi</p>
                            </div>
                        </div>
                    </div>
                    <!-- More Testimonials (Simplified for brevity) -->
                    <div class="bg-white p-6 rounded-3xl shadow-sm italic">
                        <div class="flex text-orange-400 mb-2">
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                        </div>
                        <p class="text-sm text-on-surface-variant mb-4">"Business has increased by 40% since I joined. The AI Parchi feature is a lifesaver; I don't have to decipher handwritten notes anymore."</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-surface-variant"></div>
                            <div>
                                <p class="font-bold text-xs">Rajesh Gupta</p>
                                <p class="text-[9px] md:text-[10px] text-on-surface-variant">Store Owner, Lucknow</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm italic">
                        <div class="flex text-orange-400 mb-2">
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                            <span class="material-symbols-outlined" data-icon="star" style="font-variation-settings: 'FILL' 1">star</span>
                        </div>
                        <p class="text-sm text-on-surface-variant mb-4">"The delivery tracking is very precise. As a working professional, knowing exactly when my groceries will arrive is a huge relief."</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-surface-variant"></div>
                            <div>
                                <p class="font-bold text-xs">Amit Verma</p>
                                <p class="text-[9px] md:text-[10px] text-on-surface-variant">Software Engineer, Bangalore</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact request -->
        <section id="contact-request" class="py-xl bg-surface-container-low">
            <div class="max-w-4xl mx-auto px-3 md:px-gutter">
        
                <div class="text-center mb-10">
                    <span class="text-primary font-bold tracking-widest uppercase text-xs">
                        Contact Us
                    </span>
        
                    <h2 class="font-display-sm text-display-sm mt-2">
                        Request a Demo
                    </h2>
        
                    <p class="text-on-surface-variant mt-3 max-w-2xl mx-auto">
                        Interested in Meri Dukan? Submit your details and our team
                        will contact you shortly.
                    </p>
                </div>
        
                <div class="bg-white rounded-3xl shadow-lg p-6 md:p-10">
        
                    @if(session('success'))
                        <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif
        
                    <form action="{{ route('contact-request.store') }}" method="POST">
                        @csrf
        
                        <div class="grid md:grid-cols-2 gap-5">
        
                            <div>
                                <label class="block mb-2 font-semibold">
                                    Email Address
                                </label>
        
                                <input
                                    type="email"
                                    name="email"
                                    required
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-primary"
                                    placeholder="Enter Email">
                            </div>
        
                            <div>
                                <label class="block mb-2 font-semibold">
                                    Mobile Number
                                </label>
        
                                <input
                                    type="text"
                                    name="mobile"
                                    maxlength="15"
                                    required
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-primary"
                                    placeholder="Enter Mobile Number">
                            </div>
        
                        </div>
        
                        <div class="mt-5">
                            <label class="block mb-2 font-semibold">
                                City
                            </label>
        
                            <input
                                type="text"
                                name="city"
                                required
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-primary"
                                placeholder="Enter City">
                        </div>
        
                        <button
                            type="submit"
                            class="mt-6 w-full premium-gradient text-white py-4 rounded-xl font-bold hover:scale-105 transition-transform">
        
                            Submit Request
        
                        </button>
        
                    </form>
        
                </div>
        
            </div>
            <!-- Contact Request Modal -->
            <div class="modal fade" id="contactRequestModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
            
                        <div class="modal-header">
                            <h5 class="modal-title">
                                Contact Requests Summary
                            </h5>
            
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
            
                        <div class="modal-body">
                            <div class="bg-white rounded-3xl shadow-lg p-6 md:p-10">
        
                                @if(session('success'))
                                    <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-700">
                                        {{ session('success') }}
                                    </div>
                                @endif
                    
                                <form action="{{ route('contact-request.store') }}" method="POST">
                                    @csrf
                    
                                    <div class="grid md:grid-cols-2 gap-5">
                    
                                        <div>
                                            <label class="block mb-2 font-semibold">
                                                Email Address
                                            </label>
                    
                                            <input
                                                type="email"
                                                name="email"
                                                required
                                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-primary"
                                                placeholder="Enter Email">
                                        </div>
                    
                                        <div>
                                            <label class="block mb-2 font-semibold">
                                                Mobile Number
                                            </label>
                    
                                            <input
                                                type="text"
                                                name="mobile"
                                                maxlength="15"
                                                required
                                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-primary"
                                                placeholder="Enter Mobile Number">
                                        </div>
                    
                                    </div>
                    
                                    <div class="mt-5">
                                        <label class="block mb-2 font-semibold">
                                            City
                                        </label>
                    
                                        <input
                                            type="text"
                                            name="city"
                                            required
                                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-primary"
                                            placeholder="Enter City">
                                    </div>
                    
                                    <button
                                        type="submit"
                                        class="mt-6 w-full premium-gradient text-white py-4 rounded-xl font-bold hover:scale-105 transition-transform">
                    
                                        Submit Request
                    
                                    </button>
                    
                                </form>
                    
                            </div>
                            
                        </div>
            
                    </div>
                </div>
            </div>
        </section>
        <!-- FAQ Accordion -->
        <section id="faq" class="py-xl">
            <div class="max-w-3xl mx-auto px-margin-mobile">
                <h2 class="font-display-sm text-display-sm text-center mb-xl">Frequently Asked Questions</h2>
                <div  class="space-y-3 md:space-y-4">
                    <details class="group bg-surface-container rounded-2xl p-4">
                        <summary class="flex justify-between items-center font-bold cursor-pointer list-none">
                                                Is Meri Dukan free to use for customers?
                                                <span class="material-symbols-outlined transition-transform group-open:rotate-180" data-icon="expand_more">expand_more</span>
                        </summary>
                        <p class="mt-4 text-sm text-on-surface-variant">Yes, the app is completely free for customers. You only pay for the products you buy from the shops.</p>
                    </details>
                    <details class="group bg-surface-container rounded-2xl p-4">
                        <summary class="flex justify-between items-center font-bold cursor-pointer list-none">
                                                How long does it take to get quotations?
                                                <span class="material-symbols-outlined transition-transform group-open:rotate-180" data-icon="expand_more">expand_more</span>
                        </summary>
                        <p class="mt-4 text-sm text-on-surface-variant">Usually, you'll start receiving quotes within 5 to 15 minutes of sending your list to local shops.</p>
                    </details>
                    <details class="group bg-surface-container rounded-2xl p-4">
                        <summary class="flex justify-between items-center font-bold cursor-pointer list-none">
                                                What if a shop doesn't have all items in my list?
                                                <span class="material-symbols-outlined transition-transform group-open:rotate-180" data-icon="expand_more">expand_more</span>
                        </summary>
                        <p class="mt-4 text-sm text-on-surface-variant">Shopkeepers will provide quotations for the items they have available. You can compare partial lists and decide accordingly.</p>
                    </details>
                    <!-- Add 9 more FAQ items here logically -->
                    <details class="group bg-surface-container rounded-2xl p-4">
                        <summary class="flex justify-between items-center font-bold cursor-pointer list-none">
                                                How do I pay for my order?
                                                <span class="material-symbols-outlined transition-transform group-open:rotate-180" data-icon="expand_more">expand_more</span>
                        </summary>
                        <p class="mt-4 text-sm text-on-surface-variant">We support UPI, Credit/Debit cards, and Cash on Delivery through our secure payment gateway.</p>
                    </details>
                    <details class="group bg-surface-container rounded-2xl p-4">
                        <summary class="flex justify-between items-center font-bold cursor-pointer list-none">
                                                Are the delivery charges fixed?
                                                <span class="material-symbols-outlined transition-transform group-open:rotate-180" data-icon="expand_more">expand_more</span>
                        </summary>
                        <p class="mt-4 text-sm text-on-surface-variant">Delivery charges depend on the distance between the store and your location, usually ranging from ₹10 to ₹30.</p>
                    </details>
                </div>
            </div>
        </section>
        <!-- Download Section -->
        <section class="py-xl" id="download">
            <div class="max-w-container-max mx-auto px-2 sm:px-3 md:px-gutter">
                <div class="premium-gradient rounded-[24px] md:rounded-[40px] p-5 md:p-xl text-on-primary flex flex-col md:flex-row items-center gap-5 md:gap-xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                    <div class="w-full md:w-2/3 relative z-10 text-center md:text-left">
                        <h2 class="text-2xl md:text-display-sm font-display-sm mb-4 md:mb-gutter leading-tight">Ready to transform your local shopping?</h2>
                        <p class="text-body-lg opacity-90 mb-xl">Download the app now and join thousands of smart shoppers in your neighborhood.</p>
                        <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
                            <button class="w-full sm:w-auto bg-black text-white px-5 md:px-8 py-3 rounded-xl flex items-center justify-center gap-3 hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined" data-icon="phone_iphone">phone_iphone</span>
                                <div class="text-left">
                                    <p class="text-[9px] md:text-[10px] uppercase">Download on the</p>
                                    <p class="text-lg font-bold leading-tight">App Store</p>
                                </div>
                            </button>
                            <button class="w-full sm:w-auto bg-black text-white px-5 md:px-8 py-3 rounded-xl flex items-center justify-center gap-3 hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined" data-icon="phone_android">phone_android</span>
                                <div class="text-left">
                                    <p class="text-[9px] md:text-[10px] uppercase">Get it on</p>
                                    <p class="text-lg font-bold leading-tight">Google Play</p>
                                </div>
                            </button>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 bg-white p-4 md:p-gutter rounded-3xl text-on-surface flex flex-col items-center">
                        <p class="text-xs font-bold mb-4 uppercase tracking-wider text-on-surface-variant">Scan to Download</p>
                        <img alt="App QR Code" class="w-28 h-28 md:w-40 md:h-40 mb-4" data-alt="A clean, minimalist QR code image centered on a white background with a subtle border. The QR code represents a link to the Meri Dukan mobile application, designed for easy scanning by users looking to download the platform on their smartphones. The overall style is functional, modern, and perfectly aligned with a professional SaaS platform identity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBqHnVvVeFIvRgzMQMNgwqJ5bY02Xn-hxekQGLg_pcrZ14nwO_jCkHkJBpvW6vBrNSlHhu7yxk5q6BUdVtUp2JYS90ek4B0u2GiQROVBKWE1zC2QPpYoXUkIqqQfDNXXAvsfzAVPxVx87suPQpUAxNKuBYX9QzGSV91CtIKH2xjd_EKt_sKt78jfEs3i9C9eRF-BpwwZge7uHubqiUEpKW6JOgHo_618WJI8jCg8geOQP2hyKeLdC6KQGWlGhHbE9_PRk-RopXzaMk"/>
                        <p class="text-caption text-center">Available on iOS & Android</p>
                    </div>
                </div>
            </div>
        </section>
@endsection  