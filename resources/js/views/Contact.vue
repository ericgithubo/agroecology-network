<script>
import AOS from "aos";
import "aos/dist/aos.css";

export default {
    data() {
        return {
            isDarkMode: false,
            form: {
                name: "",
                email: "",
                message: "",
            },
            showPopup: false,
            shownOnce: false,
            hideTimeout: null,
            reappearTimeout: null,
            whatsappLink: "https://wa.me/256776270899",
        };
    },
    methods: {
        async handleSubmit() {
            const token = document.cookie
                .split('; ')
                .find((row) => row.startsWith('XSRF-TOKEN='));

            const csrf = token ? decodeURIComponent(token.split('=')[1]) : '';

            try {
                const response = await fetch('/contact-message', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-XSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify(this.form),
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to send message.');
                }

                alert(result.message || 'Message sent!');
                this.form.name = "";
                this.form.email = "";
                this.form.message = "";
            } catch (error) {
                alert(error.message || 'Something went wrong. Please try again.');
            }
        },
        showTweet() {
            if (!this.shownOnce) {
                this.showPopup = true;
                this.shownOnce = true;

                this.hideTimeout = setTimeout(() => {
                    this.showPopup = false;

                    this.reappearTimeout = setTimeout(() => {
                        this.showPopup = true;
                    }, 10000);
                }, 10000);
            }
        },
        dismissPopup() {
            this.showPopup = false;
            clearTimeout(this.hideTimeout);
            clearTimeout(this.reappearTimeout);
        },
    },
    mounted() {
        AOS.init({
            duration: 1000,
            once: true,
        });

        setTimeout(this.showTweet, 5000);

        if (!window.twttr) {
            const twitterScript = document.createElement("script");
            twitterScript.setAttribute("src", "https://platform.twitter.com/widgets.js");
            twitterScript.setAttribute("async", "");
            twitterScript.setAttribute("charset", "utf-8");
            document.head.appendChild(twitterScript);
        } else if (
            window.twttr &&
            typeof window.twttr.widgets !== "undefined" &&
            typeof window.twttr.widgets.load === "function"
        ) {
            window.twttr.widgets.load();
        }
    },
    beforeUnmount() {
        clearTimeout(this.hideTimeout);
        clearTimeout(this.reappearTimeout);
    },
};
</script>

<template>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(34,197,94,0.15),_transparent_28%),linear-gradient(135deg,_#f7fbf6_0%,_#eef8ee_100%)] pt-24">
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/assets/images/gard.jpeg')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b2f12]/90 via-[#185126]/80 to-[#3a7f45]/60"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.18),_transparent_34%)]"></div>

            <div class="relative mx-auto flex min-h-[360px] max-w-7xl items-center px-6 py-24 lg:px-8">
                <div class="max-w-4xl rounded-[2rem] border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-md" data-aos="fade-up">
                    <p class="mb-4 inline-flex rounded-full border border-emerald-200/40 bg-emerald-100/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-emerald-100">
                        Connect with us
                    </p>
                    <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl">
                        We’d love to hear from you and explore meaningful partnerships.
                    </h1>
                    <p class="mt-5 max-w-3xl text-lg leading-8 text-emerald-50/90">
                        Reach out for collaboration, support, or to learn more about our work in agroecology and rural resilience.
                    </p>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr]">
                <div class="rounded-[2.25rem] border border-emerald-100 bg-white p-8 shadow-[0_20px_60px_rgba(17,24,39,0.06)]" data-aos="fade-right">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Send us a message</p>
                    <h2 class="mt-3 text-3xl font-semibold text-[#1f4d1f]">We’re here to listen and collaborate.</h2>
                    <p class="mt-3 text-lg text-gray-600">
                        Whether you are a partner, donor, volunteer, or community member, we welcome your ideas and support.
                    </p>

                    <form class="mt-8 space-y-4" @submit.prevent="handleSubmit">
                        <input v-model="form.name" type="text" placeholder="Your name" class="w-full rounded-2xl border border-emerald-200 bg-[#f7fbf6] px-4 py-3 outline-none ring-0 transition focus:border-[#235620] focus:bg-white dark:border-emerald-800 dark:bg-slate-900 dark:text-slate-100" required />
                        <input v-model="form.email" type="email" placeholder="Your email" class="w-full rounded-2xl border border-emerald-200 bg-[#f7fbf6] px-4 py-3 outline-none transition focus:border-[#235620] focus:bg-white dark:border-emerald-800 dark:bg-slate-900 dark:text-slate-100" required />
                        <textarea v-model="form.message" rows="6" placeholder="Tell us how we can help" class="w-full rounded-2xl border border-emerald-200 bg-[#f7fbf6] px-4 py-3 outline-none transition focus:border-[#235620] focus:bg-white dark:border-emerald-800 dark:bg-slate-900 dark:text-slate-100" required></textarea>
                        <button type="submit" class="rounded-full bg-[#235620] px-6 py-3 font-semibold text-white transition hover:bg-[#174117]">
                            Send message
                        </button>
                    </form>
                </div>

                <div class="space-y-6" data-aos="fade-left">
                    <div class="rounded-[2.25rem] border border-emerald-100 bg-[#235620] p-8 text-white shadow-[0_20px_60px_rgba(17,24,39,0.06)]">
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-200">Get in touch</p>
                        <h3 class="mt-3 text-3xl font-semibold">Contact details</h3>
                        <div class="mt-8 space-y-4 text-sm leading-7 text-emerald-50/90">
                            <p><span class="font-semibold text-white">Address:</span> Kawang Village, Alerek Town Council, P.O. Box 870168, Kotido, Uganda</p>
                            <p><span class="font-semibold text-white">Phone:</span> +256 776 270 899</p>
                            <p><span class="font-semibold text-white">Email:</span> info@ruralagronet.org</p>
                            <a :href="whatsappLink" target="_blank" class="inline-flex items-center rounded-full border border-white/30 bg-white/10 px-4 py-2 font-semibold text-white transition hover:bg-white/20">
                                <i class="fab fa-whatsapp mr-2"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="rounded-[2.25rem] border border-emerald-100 bg-white p-8 shadow-[0_20px_60px_rgba(17,24,39,0.06)]">
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Follow us</p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="https://www.facebook.com/share/1AXvp1sHM1/" target="_blank" class="rounded-full border border-emerald-200 p-3 text-[#235620] transition hover:bg-emerald-50">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://x.com/RuralAgroNet?t=2H8Iq0QbfPWcgZWlQxnYdA&s=09" target="_blank" class="rounded-full border border-emerald-200 p-3 text-[#235620] transition hover:bg-emerald-50">
                                <i class="fab fa-x-twitter"></i>
                            </a>
                            <a href="https://www.youtube.com/@RuralAgroecologyNetwork" target="_blank" class="rounded-full border border-emerald-200 p-3 text-[#235620] transition hover:bg-emerald-50">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="https://www.linkedin.com/company/rural-agroecology-network/" target="_blank" class="rounded-full border border-emerald-200 p-3 text-[#235620] transition hover:bg-emerald-50">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://www.instagram.com/rural.agroecology.network?igsh=YzljYTk1ODg3Zg==" target="_blank" class="rounded-full border border-emerald-200 p-3 text-[#235620] transition hover:bg-emerald-50">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
