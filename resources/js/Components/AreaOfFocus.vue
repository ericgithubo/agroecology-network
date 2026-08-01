<template>
    <section id="focus" class="bg-gradient-to-b from-emerald-50 via-white to-slate-50 py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto mb-12 max-w-3xl text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Our focus areas</p>
                <h2 class="mt-4 text-3xl font-bold text-slate-900 sm:text-4xl">Practical programs that make rural resilience visible.</h2>
                <p class="mt-4 text-lg leading-8 text-slate-600">
                    From food systems to environmental education, each initiative is designed to strengthen communities and regenerate landscapes.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <article v-for="program in programs" :key="program.title" class="group relative overflow-hidden rounded-[1.75rem] min-h-[280px] shadow-xl">
                    <div class="absolute inset-0 bg-cover bg-center" :style="{ backgroundImage: `url(${program.image})` }"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/60 to-slate-700/20"></div>
                    <div class="relative flex h-full flex-col justify-end p-6 text-white">
                        <div class="mb-4 inline-flex w-fit rounded-full border border-white/20 bg-white/10 px-3 py-2 text-sm backdrop-blur">
                            <i :class="program.icon"></i>
                        </div>
                        <h3 class="text-xl font-semibold">{{ program.title }}</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-200">{{ program.description }}</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>

<script setup>
import farmImage from "../../../public/assets/images/farm.jpeg";
import cabImage from "../../../public/assets/images/cab.jpg";
import faqImage from "../../../public/assets/images/faq.jpg";
import communityImage from "../../../public/assets/images/com.jpeg";

const programs = [
    {
        title: "Agroecological farming",
        icon: "fas fa-seedling ml-1",
        description: "Practical training on soil restoration, climate-smart cultivation, and regenerative production.",
        image: farmImage,
    },
    {
        title: "Biodiversity conservation",
        icon: "fas fa-leaf ml-1",
        description: "Protecting native seeds, woodlands, and natural resources for long-term ecological balance.",
        image: cabImage,
    },
    {
        title: "Environmental education",
        icon: "fas fa-graduation-cap ml-1",
        description: "Raising awareness through learning events, demonstration sites, and youth engagement.",
        image: faqImage,
    },
    {
        title: "Youth empowerment",
        icon: "fas fa-hands-helping ml-1",
        description: "Equipping young farmers and leaders with practical skills, networks, and confidence.",
        image: communityImage,
    },
];
</script>
