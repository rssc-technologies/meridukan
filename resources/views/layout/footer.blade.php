      <!-- Footer -->
        <footer id="contact" class="bg-inverse-surface dark:bg-surface-container-highest text-white py-xl w-full rounded-t-[40px]">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-40 h-40 bg-primary/10 blur-3xl rounded-full"></div>
                <div class="max-w-container-max mx-auto px-3 md:px-gutter grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-xl">
                    <div  class="text-center md:text-left hover:-translate-y-1 transition-all duration-300">
                        <div class="flex flex-col md:flex-row items-center justify-center md:justify-start gap-2 mb-gutter">
                            <!--<span class="material-symbols-outlined text-primary-fixed text-3xl" data-icon="storefront">storefront</span>-->
                            <img src="{{ asset('images/hero-mobile.png') }}"  width='50' height=50 class="hover:scale-110 transition duration-300">
                            <span class="font-headline-md text-headline-md font-bold text-primary-fixed">Meri Dukan</span>
                        </div>
                        <p class="text-body-md text-secondary-fixed-dim">Empowering local commerce through smart logistics and AI-driven order management.</p>
                    </div>
                    <div class="grid grid-cols-2 md:contents gap-8 md:gap-6 mt-4 md:mt-0">
        
                        <div class="text-left animate-fade-up">
                            <h4 class="font-bold mb-gutter text-primary-fixed">Company</h4>
                            <ul class="space-y-3 text-secondary-fixed-dim">
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="#">About Us</a></li>
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="#shopkeepers">Shopkeeper</a></li>
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="#customers">Customer</a></li>
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="#contact">Contact</a></li>
                            </ul>
                        </div>
                    
                        <div class="text-right md:text-left animate-fade-up">
                            <h4 class="font-bold mb-gutter text-primary-fixed">Legal</h4>
                            <ul class="space-y-3 text-secondary-fixed-dim">
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="{{ route('terms-conditions') }}">Terms of Service</a></li>
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="{{ route('merchant-policy') }}">Merchant Policy</a></li>
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="{{ route('cookie-policy') }}">Cookie Policy</a></li>
                                <li><a class="hover:text-primary-fixed-dim transition-colors" href="{{ route('delete-request-form') }}">Account Delete Request</a></li>
                            </ul>
                        </div>
                    
                    </div>
                    <!--<div class="text-center md:text-left hover:-translate-y-1 transition-all duration-300">-->
                    <!--    <h4 class="font-bold mb-gutter text-primary-fixed">Follow Us</h4>-->
                    <!--    <div class="flex justify-center md:justify-start gap-4">-->
                    <!--        <a class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-primary hover:scale-110 hover:-translate-y-1 hover:rotate-6 transition-all duration-300" href="#">-->
                    <!--            <span class="material-symbols-outlined" data-icon="share">share</span>-->
                    <!--        </a>-->
                    <!--        <a class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:scale-110 hover:-translate-y-1 hover:rotate-6 transition-all duration-300" href="#">-->
                    <!--            <span class="material-symbols-outlined" data-icon="public">public</span>-->
                    <!--        </a>-->
                    <!--    </div>-->
                    <!--</div>-->
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center text-center gap-3 max-w-container-max mx-auto px-3 md:px-gutter mt-xl pt-gutter border-t border-white/10 text-center text-caption text-secondary-fixed-dim">
                    <p>© {{ date('Y')}} Meri Dukan. Empowering local commerce through smart logistics.</p>
                </div>
            </div>
        </footer>
<style>
    
.privacy-banner {
    background: #907d75;
    padding: 65px 0;
    text-align: center; 
    margin-top: 100px;
}

.privacy-breadcrumb {
    display: flex;
    justify-content: center;
    gap: 10px;
    font-size: 14px;
    color: white;
    margin-bottom: 18px;
}

.privacy-breadcrumb a {
    color: white;
    text-decoration: none;
}

.privacy-breadcrumb a:hover {
    color: white;
}

.privacy-banner h1 {
    font-size: 38px;
    font-weight: 600;
    color: white;
    margin-bottom: 12px;
}

.privacy-banner p {
    color: white;
    font-size: 15px;
    margin: 0;
}

.privacy-content {
    padding: 65px 0;
    max-width: 950px;
    margin: auto;
}

.privacy-section {
    display: flex;
    gap: 30px;
    padding: 35px 0;
    border-bottom: 1px solid #eee;
}

.section-number {
    font-size: 25px;
    font-weight: 600;
    color: #b18a58;
    min-width: 45px;
}

.privacy-section h2 {
    font-size: 23px;
    font-weight: 600;
    color: #252525;
    margin-bottom: 18px;
}

.privacy-section p {
    font-size: 15px;
    line-height: 1.9;
    color: #666;
    margin-bottom: 14px;
}

.privacy-section:last-child {
    border-bottom: none;
}

@media (max-width: 576px) {
    .privacy-banner {
        padding: 45px 15px;
    }

    .privacy-banner h1 {
        font-size: 29px;
    }

    .privacy-content {
        padding: 35px 20px;
    }

    .privacy-section {
        gap: 15px;
        padding: 25px 0;
    }

    .privacy-section h2 {
        font-size: 19px;
    }

    .privacy-section p {
        font-size: 14px;
    }
}

</style>        
        <script>
            // Simple micro-interactions for navbar
            window.addEventListener('scroll', () => {
                const nav = document.querySelector('nav');
                if (window.scrollY > 20) {
                    nav.classList.add('h-16');
                    nav.classList.remove('h-20');
                    nav.classList.add('shadow-lg');
                } else {
                    nav.classList.add('h-20');
                    nav.classList.remove('h-16');
                    nav.classList.remove('shadow-lg');
                }
            });
    
            // Mobile menu toggle logic
            // const menuBtn = document.querySelector('button.md\\:hidden');
            // menuBtn.addEventListener('click', () => {
            //     alert('Mobile navigation would expand here in the full implementation.');
            // });
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
            
                let modal = new bootstrap.Modal(
                    document.getElementById('contactRequestModal')
                );
            
                modal.show();
            
            });
        </script>
    </body>
</html>