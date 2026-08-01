<template>
    <section class="bg-white py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto mb-12 max-w-3xl text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Our core values</p>
                <h2 class="mt-4 text-3xl font-bold text-slate-900 sm:text-4xl">The principles that guide every action.</h2>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <div v-for="value in values" :key="value.id" class="group overflow-hidden rounded-[1.75rem] border border-emerald-100 bg-slate-50 shadow-lg transition hover:-translate-y-1 hover:shadow-xl dark:border-emerald-800 dark:bg-slate-900 dark:shadow-slate-950/30">
                    <div class="h-36 bg-cover bg-center" :style="{ backgroundImage: `url(${value.image})` }"></div>
                    <div class="p-6">
                        <div class="mb-4 inline-flex rounded-full bg-emerald-700 p-3 text-white">
                            <i :class="value.icon"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-900 dark:text-slate-100">{{ value.title }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">{{ value.short }}</p>
                        <button @click="openModal(value)" class="mt-5 rounded-full bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800">
                            Read more
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="selectedValue" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 px-4 backdrop-blur">
                <div class="w-full max-w-lg rounded-[1.75rem] bg-white p-8 shadow-2xl">
                    <button @click="closeModal" class="mb-4 ml-auto flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-700 transition hover:bg-slate-200">
                        &times;
                    </button>
                    <div class="mb-4 inline-flex rounded-full bg-emerald-700 p-3 text-white">
                        <i :class="selectedValue.icon"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-slate-900">{{ selectedValue.title }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ selectedValue.description }}</p>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from "vue";
import sustainabilityImage from "../../../public/assets/images/mt.jpg";
import biodiversityImage from "../../../public/assets/images/cab2.jpg";
import communityImage from "../../../public/assets/images/gard.jpeg";
import centeredActionImage from "../../../public/assets/images/abura.png";
import innovationImage from "../../../public/assets/images/alfred.jpg";

const selectedValue = ref(null);
const values = [
    {
        id: 1,
        icon: "fas fa-leaf",
        title: "Sustainability",
        short: "We protect soils, seeds, and livelihoods through restorative farming and climate-smart methods.",
        description: "We champion agroecological methods such as composting, crop rotation, water conservation, and organic soil health practices so that food systems remain productive, resilient, and environmentally responsible.",
        image: sustainabilityImage,
    },
    {
        id: 2,
        icon: "fas fa-seedling",
        title: "Biodiversity conservation",
        short: "We revive native species and preserve local genetic resources.",
        description: "We value the restoration of indigenous seeds, woodlands, and ecosystems through community-led conservation practices that protect biodiversity for current and future generations.",
        image: biodiversityImage,
    },
    {
        id: 3,
        icon: "fas fa-users-cog",
        title: "Community empowerment",
        short: "We equip women, youths, and leaders with skills and voices to lead change.",
        description: "Through mentorship, training, and local leadership support, we strengthen community capacity to make informed decisions and build durable solutions together.",
        image: communityImage,
    },
    {
        id: 4,
        icon: "fas fa-home",
        title: "Community-centered action",
        short: "Our initiatives are built around lived priorities and local ownership.",
        description: "All of our solutions are rooted in the realities of rural communities, ensuring relevance, trust, and long-term sustainability.",
        image: centeredActionImage,
    },
    {
        id: 5,
        icon: "fas fa-lightbulb",
        title: "Innovation",
        short: "We blend local knowledge with modern tools for practical impact.",
        description: "We connect traditional wisdom with contemporary science to create adaptable solutions for agriculture, climate action, food security, and youth livelihoods.",
        image: innovationImage,
    },
];

const openModal = (value) => {
    selectedValue.value = value;
};

const closeModal = () => {
    selectedValue.value = null;
};
</script>
