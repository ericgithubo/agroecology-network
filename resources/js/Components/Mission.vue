<template>
    <section class="bg-slate-50 py-24">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8">
            <div class="overflow-hidden rounded-[2rem] border border-emerald-100 shadow-2xl">
                <div class="h-full min-h-[320px] bg-cover bg-center p-8" style="background-image: linear-gradient(135deg, rgba(2, 6, 23, 0.82), rgba(6, 78, 59, 0.64)), url('/assets/images/about.jpg');">
                    <div class="max-w-lg rounded-[1.5rem] bg-white/90 p-8 shadow-xl backdrop-blur">
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Mission and vision</p>
                        <h2 class="mt-4 text-3xl font-bold text-slate-900">Our work is driven by dignity, land restoration, and community power.</h2>
                        <p class="mt-4 text-base leading-7 text-slate-700">
                            We partner with rural communities to restore soils, revive biodiversity, improve food security, and grow leadership across generations.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div v-for="item in highlights" :key="item.title" class="rounded-[1.5rem] border border-emerald-100 bg-white p-6 shadow-lg transition hover:-translate-y-1 hover:shadow-xl dark:border-emerald-800 dark:bg-slate-900 dark:shadow-slate-950/30">
                    <div class="mb-4 inline-flex rounded-full bg-emerald-100 p-3 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-200">
                        <i :class="item.icon"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-slate-100">{{ item.title }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">{{ item.content }}</p>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
const highlights = [
    {
        title: "Our mission",
        icon: "fas fa-bullseye text-lg",
        content: "To empower rural communities through sustainable agroecological practices that restore ecosystems, strengthen food security, and improve livelihoods.",
    },
    {
        title: "Our vision",
        icon: "fas fa-eye text-lg",
        content: "A resilient rural future where biodiversity flourishes, farmers lead local change, and healthy landscapes sustain generations.",
    },
    {
        title: "Gender equity",
        icon: "fas fa-venus-mars text-lg",
        content: "We prioritize the inclusion of women and youths, ensuring they are leaders in training, decision-making, and community transformation.",
    },
    {
        title: "Community commitment",
        icon: "fas fa-hands-helping text-lg",
        content: "Every initiative is shaped with local people, ensuring relevance, ownership, and long-term sustainability.",
    },
];
</script>
