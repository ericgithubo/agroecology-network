<template>
    <section class="bg-slate-50 py-24">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8">
            <div class="overflow-hidden rounded-[2rem] border border-emerald-100 shadow-xl">
                <img :src="faqImage" alt="Community members discussing local solutions" class="h-full w-full object-cover" />
            </div>

            <div class="rounded-[2rem] border border-emerald-100 bg-white p-8 shadow-xl">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Frequently asked questions</p>
                <h2 class="mt-3 text-3xl font-bold text-slate-900">Answers to common questions about our work.</h2>

                <div class="mt-8 space-y-3">
                    <div v-for="item in faqs" :key="item.id" class="overflow-hidden rounded-2xl border border-slate-200">
                        <button class="flex w-full items-center justify-between px-4 py-4 text-left text-base font-semibold text-slate-800" @click="toggle(item.id)">
                            <span>{{ item.question }}</span>
                            <i :class="openItem === item.id ? 'fas fa-minus text-emerald-700' : 'fas fa-plus text-slate-500'" class="text-sm"></i>
                        </button>
                        <div v-if="openItem === item.id" class="border-t border-slate-100 bg-slate-50 px-4 py-4 text-sm leading-7 text-slate-600">
                            {{ item.answer }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from "vue";
import faqImage from "../../../public/assets/images/faq.jpg";

const openItem = ref("faq-1");
const faqs = [
    {
        id: "faq-1",
        question: "Who we are",
        answer: "We are a grassroots, youth-led nonprofit organization based in Karamoja, Uganda, promoting agroecology, biodiversity, and environmental conservation to build resilient rural communities.",
    },
    {
        id: "faq-2",
        question: "Our areas of focus",
        answer: "Our work centers on agroecological farming, biodiversity conservation, environmental education, youth empowerment, and community resilience.",
    },
    {
        id: "faq-3",
        question: "How we work",
        answer: "We combine participatory learning, farmer-to-farmer extension, local partnerships, and regenerative practices to ensure solutions are practical and lasting.",
    },
];

const toggle = (id) => {
    openItem.value = openItem.value === id ? null : id;
};
</script>
