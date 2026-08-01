<script>
import AOS from "aos";
import "aos/dist/aos.css";

import Services from "../Components/Services.vue";
import HowWeWork from "../Components/HowWeWork.vue";
import Where from "../Components/Where.vue";

export default {
    name: "About",
    components: {
        Services,
        HowWeWork,
        Where,
    },
    data() {
        return {
            isDarkMode: false,
            focusAreas: [
                {
                    title: "Agroecology training",
                    description:
                        "We equip farmers with practical, climate-smart methods that restore soil health and strengthen household food security.",
                },
                {
                    title: "Seed sovereignty",
                    description:
                        "We protect indigenous seed knowledge and encourage community-led seed saving that improves resilience.",
                },
                {
                    title: "Community resilience",
                    description:
                        "We support women, youth, and families with tools that build livelihoods, dignity, and long-term sustainability.",
                },
            ],
        };
    },
    mounted() {
        AOS.init({
            duration: 1000,
            once: true,
        });
    },
};
</script>

<template>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(34,197,94,0.15),_transparent_28%),linear-gradient(135deg,_#f7fbf6_0%,_#eef8ee_100%)] pt-24">
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/assets/images/gard.jpeg')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b2f12]/90 via-[#185126]/80 to-[#3a7f45]/60"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.16),_transparent_38%)]"></div>

            <div class="relative mx-auto flex min-h-[440px] max-w-7xl items-center px-6 py-24 lg:px-8">
                <div class="max-w-4xl rounded-[2rem] border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-md" data-aos="fade-up">
                    <p class="mb-4 inline-flex rounded-full border border-emerald-200/40 bg-emerald-100/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-emerald-100">
                        About our organization
                    </p>
                    <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Building resilient rural food systems with agroecology at the center.
                    </h1>
                    <p class="mt-6 max-w-3xl text-lg leading-8 text-emerald-50/90">
                        Rural Agroecology Network is a youth-led nonprofit working with communities across Karamoja to restore biodiversity, protect the environment, and strengthen food sovereignty.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <div class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium text-emerald-50">
                            Community-led action
                        </div>
                        <div class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium text-emerald-50">
                            Climate resilience
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr]">
                <div class="rounded-[2.25rem] border border-emerald-100 bg-white p-8 shadow-[0_20px_60px_rgba(17,24,39,0.06)]" data-aos="fade-right">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Who we are</p>
                    <h2 class="mt-4 text-3xl font-semibold text-[#1f4d1f]">We are rooted in community-led transformation.</h2>
                    <p class="mt-5 text-lg leading-8 text-gray-700">
                        Founded in response to environmental decline, food insecurity, and the loss of indigenous knowledge, our work brings together farmers, women, youth, and partners to restore landscapes and improve livelihoods through practical agroecological approaches.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <button
                            type="button"
                            class="rounded-full bg-[#235620] px-6 py-3 font-semibold text-white transition hover:bg-[#174117]"
                            data-bs-toggle="modal"
                            data-bs-target="#cccModal"
                        >
                            Read our story
                        </button>
                        <a href="/contact" class="rounded-full border border-[#235620] px-6 py-3 font-semibold text-[#235620] transition hover:bg-emerald-50">
                            Connect with us
                        </a>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2" data-aos="fade-left">
                    <div class="rounded-[1.5rem] border border-emerald-100 bg-[#f3fff4] p-6 shadow-sm">
                        <p class="text-4xl font-bold text-[#235620]">4+</p>
                        <p class="mt-2 text-sm font-semibold uppercase tracking-[0.25em] text-emerald-700">years of action</p>
                        <p class="mt-3 text-sm leading-6 text-gray-600">Supporting rural communities with practical, low-cost solutions.</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-emerald-100 bg-[#f7fbff] p-6 shadow-sm">
                        <p class="text-4xl font-bold text-[#235620]">100%</p>
                        <p class="mt-2 text-sm font-semibold uppercase tracking-[0.25em] text-emerald-700">community-focused</p>
                        <p class="mt-3 text-sm leading-6 text-gray-600">Designing our work around local knowledge and lived realities.</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-emerald-100 bg-[#fffdf3] p-6 shadow-sm sm:col-span-2">
                        <p class="text-4xl font-bold text-[#235620]">Karamoja</p>
                        <p class="mt-2 text-sm font-semibold uppercase tracking-[0.25em] text-emerald-700">Our home region</p>
                        <p class="mt-3 text-sm leading-6 text-gray-600">We work in some of Uganda’s most climate-stressed communities, helping families adapt and thrive.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 pb-16 lg:px-8">
            <div class="rounded-[2.25rem] border border-emerald-100 bg-gradient-to-br from-[#f3fff4] to-[#eef7ff] p-8 shadow-[0_20px_60px_rgba(17,24,39,0.06)]" data-aos="fade-up">
                <div class="mb-8 max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Our focus areas</p>
                    <h3 class="mt-3 text-3xl font-semibold text-[#1f4d1f]">Practical pathways for climate resilience and food security.</h3>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <div v-for="area in focusAreas" :key="area.title" class="rounded-[1.5rem] border border-white/70 bg-white/80 p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <h4 class="text-xl font-semibold text-[#235620]">{{ area.title }}</h4>
                        <p class="mt-3 text-sm leading-7 text-gray-600">{{ area.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal fade" id="cccModal" tabindex="-1" aria-labelledby="cccModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-[#235620] text-white">
                        <h5 class="modal-title" id="cccModalLabel">Background of the organization</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body whitespace-pre-line bg-[#f7fbf6] text-gray-700">
                        Rural Agroecology Network is a grassroots, youth-led nonprofit and a member of the Agroecology Coalition. We work to promote sustainable agriculture, environmental protection, and biodiversity conservation in Karamoja, Northeastern Uganda.

                        Our journey began in 2022 when a small group of young people chose to respond to worsening environmental degradation, food insecurity, and the loss of indigenous agricultural knowledge. Today, we stand with farmers, women, and youth to reclaim traditional practices, protect biodiversity, and build climate-resilient food systems.

                        Our work focuses on three priorities:
                        • Biodiversity conservation and seed sovereignty
                        • Environmental restoration and climate-smart farming
                        • Food security, nutrition, and livelihood resilience
                    </div>
                    <div class="modal-footer bg-white">
                        <button type="button" class="rounded-full bg-[#235620] px-5 py-2 text-white" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <Where />
        <Services />
        <HowWeWork />
    </div>
</template>

<style scoped>
.modal-body {
    font-size: 1rem;
    line-height: 1.8;
}
</style>
