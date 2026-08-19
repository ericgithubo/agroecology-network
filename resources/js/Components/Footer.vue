<script setup>
const footerLogo = "/assets/images/ran.png";

const socialLinks = [
    { href: "https://www.facebook.com/share/1AXvp1sHM1/", icon: "fab fa-facebook-f" },
    { href: "https://www.youtube.com/@RuralAgroecologyNetwork", icon: "fab fa-youtube" },
    { href: "https://www.linkedin.com/company/rural-agroecology-network/", icon: "fab fa-linkedin-in" },
    { href: "https://x.com/RuralAgroNet?t=2H8Iq0QbfPWcgZWlQxnYdA&s=09", icon: "fab fa-x-twitter" },
    { href: "https://www.instagram.com/rural.agroecology.network?igsh=YzljYTk1ODg3Zg==", icon: "fab fa-instagram" },
];
</script>

<template>
    <footer class="footer-custom">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
            <div class="mb-10 rounded-[2rem] border border-white/10 bg-white/10 p-6 backdrop-blur-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-emerald-200">Community-led transformation</p>
                        <h5 class="mt-2 text-2xl font-semibold text-white">Resilient farms, restored ecosystems, and stronger rural futures.</h5>
                    </div>
                    <router-link to="/donate" class="rounded-full bg-white px-5 py-3 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-100">Support our work</router-link>
                </div>
            </div>
            <div class="grid gap-10 lg:grid-cols-[1.2fr_0.7fr_0.7fr_1fr]">
                <div>
                    <img :src="footerLogo" alt="Logo" class="footer-logo" />
                    <h6 class="text-uppercase">Rural Agroecological Network</h6>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Building resilient rural futures through agroecology, biodiversity restoration, and community-led action.</p>
                    <h5 class="mt-6 text-lg font-semibold">Follow us</h5>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a v-for="link in socialLinks" :key="link.href" :href="link.href" target="_blank" rel="noopener noreferrer" class="social-icon">
                            <i :class="link.icon"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h6>Quick links</h6>
                    <ul class="mt-4 space-y-2 text-sm text-slate-300">
                        <li><router-link to="/">Home</router-link></li>
                        <li><router-link to="/About-us">About us</router-link></li>
                        <li><router-link to="/our-gallery">Gallery</router-link></li>
                        <li><router-link to="/blogs">Blogs/News</router-link></li>
                    </ul>
                </div>

                <div>
                    <h6>Programs</h6>
                    <ul class="mt-4 space-y-2 text-sm text-slate-300">
                        <li>Biodiversity conservation</li>
                        <li>Community empowerment</li>
                        <li>Food security and resilience</li>
                    </ul>
                </div>

                <div>
                    <h6>Contact</h6>
                    <p class="mt-4 text-sm leading-7 text-slate-300"><i class="fas fa-map-marker-alt me-2"></i>Kawang Village, Alerek Town Council, Kotido, Uganda</p>
                    <p class="mt-2 text-sm text-slate-300"><i class="fas fa-envelope me-2"></i>info@ruralagronet.org</p>
                    <p class="mt-2 text-sm text-slate-300"><i class="fas fa-phone me-2"></i>+256 776 270 899</p>
                    <div class="mt-6 flex flex-col gap-3">
                        <router-link to="/contact-us" class="rounded-full border border-white/20 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-white/10">Partner with us</router-link>
                        <router-link to="/donate" class="rounded-full bg-white px-4 py-3 text-center text-sm font-semibold text-emerald-900 transition hover:bg-emerald-100">Donate to support</router-link>
                    </div>
                </div>
            </div>

            <div class="mt-10 border-t border-white/10 pt-6 text-center text-sm text-slate-400">
                <p>&copy; 2026 Rural Agroecological Network. All rights reserved.</p>
                <p class="mt-2">Crafted with care for communities, ecosystems, and lasting rural impact.</p>
                <p class="mt-2">Developed by <a href="https://www.cotiafrica.com" target="_blank" rel="noopener noreferrer" class="text-emerald-300">CodeToInnovate Africa</a></p>
            </div>
        </div>

        <a href="https://wa.me/0776270899" class="floating-action whatsapp" aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="https://x.com/RuralAgroNet?t=2H8Iq0QbfPWcgZWlQxnYdA&s=09" class="floating-action x" aria-label="X">
            <i class="fab fa-x-twitter"></i>
        </a>
    </footer>
</template>

<style scoped>
.footer-custom {
    position: relative;
    background: linear-gradient(135deg, #0f2413 0%, #16381d 100%);
    color: #f8fafc;
    overflow: hidden;
}

.footer-custom::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at top right, rgba(74, 222, 128, 0.16), transparent 30%);
    pointer-events: none;
}

.footer-logo {
    width: 110px;
    height: auto;
    object-fit: contain;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid rgba(255,255,255,0.12);
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.18);
    padding: 6px;
    display: block;
}

.social-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 999px;
    background: rgba(255,255,255,0.08);
    color: white;
    transition: transform 0.2s ease, background 0.2s ease;
}

.social-icon:hover {
    transform: translateY(-2px);
    background: rgba(255,255,255,0.18);
}

.floating-action {
    position: fixed;
    right: 20px;
    z-index: 50;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 54px;
    height: 54px;
    border-radius: 999px;
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-decoration: none;
}

.whatsapp {
    bottom: 24px;
    background: #25d366;
}

.x {
    bottom: 90px;
    background: #0f172a;
}

@media (max-width: 640px) {
    .floating-action {
        right: 12px;
        width: 48px;
        height: 48px;
    }

    .x {
        bottom: 76px;
    }
}
</style>
