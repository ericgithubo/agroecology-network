<script>
import AOS from "aos";
import "aos/dist/aos.css";

export default {
    name: "SickleCellGallery",
    data() {
        return {
            isDarkMode: false,
            images: [
                { src: "/assets/images/sedd.jpg", alt: "Community seed saving activity" },
                { src: "/assets/images/about.jpg", alt: "Field training session" },
                { src: "/assets/images/faq.jpg", alt: "Farmers learning together" },
                { src: "/assets/images/landing.jpg", alt: "Rural landscape in focus" },
                { src: "/assets/images/cab2.jpg", alt: "Community outreach event" },
                { src: "/assets/images/mt.jpg", alt: "Agroecology demonstration plot" },
                { src: "/assets/images/bush.jpg", alt: "Community nutrition project" },
                { src: "/assets/images/sim.jpg", alt: "Youth-led field engagement" },
                { src: "/assets/images/shop.jpg", alt: "Supportive local enterprise" },
                { src: "/assets/images/farm.jpeg", alt: "Sustainable farming practice" },
                { src: "/assets/images/com.jpeg", alt: "Community-led action" },
            ],
            showPopup: false,
            shownOnce: false,
            hideTimeout: null,
            reappearTimeout: null,
        };
    },
    methods: {
        openModal(imageSrc) {
            console.log("Opening modal with image:", imageSrc);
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
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.18),_transparent_36%)]"></div>

            <div class="relative mx-auto flex min-h-[340px] max-w-7xl items-center px-6 py-24 lg:px-8">
                <div class="max-w-4xl rounded-[2rem] border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-md" data-aos="fade-up">
                    <p class="mb-4 inline-flex rounded-full border border-emerald-200/40 bg-emerald-100/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-emerald-100">
                        Photo stories
                    </p>
                    <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl">
                        Moments from the field, the community, and the journey of restoration.
                    </h1>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
            <div class="mb-8 rounded-[2rem] border border-emerald-100 bg-white/80 p-6 shadow-[0_20px_60px_rgba(17,24,39,0.06)] sm:flex sm:items-end sm:justify-between" data-aos="fade-up">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Our gallery</p>
                    <h2 class="mt-2 text-3xl font-semibold text-[#1f4d1f]">A visual record of impact and community action.</h2>
                </div>
                <p class="mt-3 max-w-2xl text-lg text-gray-600 sm:mt-0">
                    Every image reflects a story of collaboration, biodiversity, and resilience in rural communities.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <div v-for="(image, index) in images" :key="index" class="group overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-[0_20px_60px_rgba(17,24,39,0.06)]" data-aos="fade-up">
                    <div class="overflow-hidden">
                        <img :src="image.src" :alt="image.alt" class="h-72 w-full object-cover transition duration-500 group-hover:scale-105" />
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-[#235620] dark:text-emerald-200">{{ image.alt }}</h3>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
