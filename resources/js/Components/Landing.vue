<template>
    <section class="relative isolate overflow-hidden bg-emerald-950 text-white">
        <div class="absolute inset-0">
            <img :src="landingHero" alt="Rural farming landscape" class="h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950/90 via-emerald-950/80 to-emerald-700/60"></div>
        </div>

        <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col justify-center px-6 py-24 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="max-w-2xl">
                    <p class="mb-4 inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.3em] text-emerald-100 backdrop-blur">
                        Rural Agroecology Network
                    </p>
                    <h1 class="text-4xl font-black leading-tight sm:text-5xl lg:text-6xl">
                        Cultivating resilient rural futures with agroecology.
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-emerald-50/90 sm:text-xl">
                        We strengthen families, restore ecosystems, and promote sustainable food systems through practical training, community leadership, and environmental stewardship.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <router-link to="/donate" class="rounded-full bg-white px-6 py-3 font-semibold text-emerald-900 transition hover:-translate-y-1 hover:bg-emerald-100">
                            Donate to support
                        </router-link>
                        <a href="#focus" class="rounded-full border border-white/40 px-6 py-3 font-semibold text-white transition hover:-translate-y-1 hover:bg-white/10">
                            Explore our work
                        </a>
                    </div>

                    <div class="mt-8 grid gap-3 sm:grid-cols-2">
                        <div v-for="(achievement, index) in achievements" :key="index" class="rounded-2xl border border-white/15 bg-white/10 px-4 py-4 backdrop-blur-sm">
                            <p class="text-2xl font-bold text-white">{{ achievement.value }}</p>
                            <p class="mt-1 text-sm text-emerald-100">{{ achievement.text }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-white/20 bg-white/10 p-3 shadow-2xl backdrop-blur-xl">
                    <img :src="communityFarmers" alt="Community farmers in the field" class="h-[420px] w-full rounded-[1.5rem] object-cover sm:h-[500px]" />
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import landingHero from "../../../public/assets/images/landing.jpg";
import communityFarmers from "../../../public/assets/images/bush.jpg";

const achievements = [
    { value: "5,000+", text: "Farmers trained" },
    { value: "12,000+", text: "Indigenous trees revived" },
    { value: "50+", text: "Dialogue sessions held" },
    { value: "15,000+", text: "Households supported" },
];
</script>
