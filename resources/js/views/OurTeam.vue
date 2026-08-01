<template>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(34,197,94,0.15),_transparent_28%),linear-gradient(135deg,_#f7fbf6_0%,_#eef8ee_100%)] pt-24">
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/assets/images/gard.jpeg')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b2f12]/90 via-[#185126]/80 to-[#3a7f45]/60"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.18),_transparent_36%)]"></div>

            <div class="relative mx-auto flex min-h-[340px] max-w-7xl items-center px-6 py-24 lg:px-8">
                <div class="max-w-4xl rounded-[2rem] border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-md" data-aos="fade-up">
                    <p class="mb-4 inline-flex rounded-full border border-emerald-200/40 bg-emerald-100/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-emerald-100">
                        Meet the people behind the mission
                    </p>
                    <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl">
                        A dedicated team guiding agroecology, resilience, and community-led change.
                    </h1>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
            <div class="mb-10 rounded-[2rem] border border-emerald-100 bg-white/80 p-8 text-center shadow-[0_20px_60px_rgba(17,24,39,0.06)]" data-aos="fade-up">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Our team</p>
                <h2 class="mt-3 text-3xl font-semibold text-[#1f4d1f]">Trusted professionals working hand-in-hand with rural communities.</h2>
                <p class="mx-auto mt-4 max-w-3xl text-lg text-gray-600">
                    From food systems leadership to climate resilience and finance, our team brings the experience needed to deliver lasting impact.
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-2 xl:grid-cols-3">
                <div v-for="member in teamMembers" :key="member.id" class="flex flex-col rounded-[2rem] border border-emerald-100 bg-white p-7 shadow-[0_20px_60px_rgba(17,24,39,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-xl" data-aos="fade-up" :data-aos-delay="member.aosDelay">
                    <img :src="member.image" :alt="member.name" class="h-40 w-full rounded-[1.25rem] object-cover ring-1 ring-emerald-100" />
                    <div class="mt-6 flex-1">
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-700 dark:text-emerald-300">{{ member.title }}</p>
                        <h3 class="mt-3 text-xl font-semibold text-[#1f4d1f] dark:text-slate-100">{{ member.name }}</h3>
                        <p class="mt-3 text-sm leading-7 text-gray-600 dark:text-slate-300">
                            {{ member.bio.split('\n')[0] || 'Committed to building resilient, people-centered food systems.' }}
                        </p>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <a v-if="member.social.linkedin" :href="member.social.linkedin" target="_blank" class="rounded-full border border-emerald-200 p-2.5 text-[#235620] transition hover:bg-emerald-50">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a v-if="member.social.twitter" :href="member.social.twitter" target="_blank" class="rounded-full border border-emerald-200 p-2.5 text-[#235620] transition hover:bg-emerald-50">
                            <i class="fab fa-x-twitter"></i>
                        </a>
                        <a v-if="member.social.facebook" :href="member.social.facebook" target="_blank" class="rounded-full border border-emerald-200 p-2.5 text-[#235620] transition hover:bg-emerald-50">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a v-if="member.social.instagram" :href="member.social.instagram" target="_blank" class="rounded-full border border-emerald-200 p-2.5 text-[#235620] transition hover:bg-emerald-50">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a v-if="member.social.github" :href="member.social.github" target="_blank" class="rounded-full border border-emerald-200 p-2.5 text-[#235620] transition hover:bg-emerald-50">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                    <button class="mt-6 rounded-full bg-[#235620] px-5 py-3 font-semibold text-white transition hover:bg-[#174117]" @click="openModal(member)">
                        View profile
                    </button>
                </div>
            </div>

            <div v-if="isModalOpen" class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/70 p-4" @click.self="closeModal">
                <div class="max-h-[90vh] w-full max-w-2xl overflow-hidden rounded-[2rem] bg-[#f7fbf6] shadow-2xl">
                    <div class="bg-[#235620] px-6 py-4 text-white">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-semibold">{{ selectedMember.name }}</h2>
                            <button class="text-2xl" @click="closeModal">&times;</button>
                        </div>
                    </div>
                    <div class="max-h-[60vh] overflow-y-auto px-6 py-5 text-gray-700">
                        <p class="whitespace-pre-line leading-8">{{ selectedMember.bio }}</p>
                    </div>
                    <div class="border-t border-emerald-100 bg-white px-6 py-4 text-right">
                        <button class="rounded-full bg-[#235620] px-5 py-2 text-white" @click="closeModal">Close</button>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";

const teamMembers = ref([
    {
        id: 1,
        name: "OGWANG Robert Rapsy",
        title: "Co-Founder and Programme Advisor",
        image: "/assets/images/robert.png",
        bio: `Robert is a dynamic Public Health Nutritionist, Researcher, and Project Manager with a strong passion for sustainable development. He holds a Bachelor of Science in Human Nutrition and a Postgraduate Diploma in Project Planning and Management from Makerere University and Uganda Management Institute, respectively. With over six years of frontline experience leading food security and livelihoods initiatives across humanitarian and development contexts, Robert has impacted the lives of more than 60,000 vulnerable individuals in Northeastern and Northwestern Uganda.

He brings a wealth of practical expertise to food security and nutrition programming, combining technical knowledge with a community-centered approach.

Robert is a committed educator, advocate, and practitioner of Nutrition for Indigenous Peoples, Agroecology, and Regenerative Agriculture. He firmly believes in the urgency of transforming food systems to create more equitable, resilient, and sustainable futures.`,
        social: {
            linkedin: "https://www.linkedin.com/in/ogwang-robert-rapsy-55a61015a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/robertrapsy.ogwang",
            instagram: "https://www.instagram.com/rapsyrobert?igsh=YzljYTk1ODg3Zg==",
        },
        aosDelay: 0,
    },
    {
        id: 2,
        name: "Babra Adiama Akello",
        title: "Co-Founder and Climate Change and Resilience Advisor",
        image: "/assets/images/bara.jpg",
        bio: `Babra Adiama Akello is a passionate advocate for transforming climate-smart agriculture and food systems across Africa. With a Master’s in Climate Change, Agriculture, and Food Security from the University of Galway, she brings a wealth of regional experience from East and Southern Africa. Her work spans NGOs, research institutions, and multilateral partnerships—focusing on sustainable livestock systems, gender equity, stakeholder engagement, and climate risk management.

At Rural Agroecology Network, Babra is helping shape inclusive, farmer-centered solutions rooted in agroecology, indigenous knowledge, and innovation.`,
        social: {
            linkedin: "https://www.linkedin.com/in/babra-adiama-akello?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/adiama.babra.39",
            instagram: "https://www.instagram.com/babra.adiama?igsh=YzljYTk1ODg3Zg==",
        },
        aosDelay: 100,
    },
    {
        id: 3,
        name: "Jaspher Ekwire",
        title: "Co-founder and Food Systems Technical Advisor",
        image: "/assets/images/jas.jpg",
        bio: `Jaspher Ekwire is a dynamic and detail-oriented Food Science professional with a strong foundation in food systems, quality assurance, and agro-industrial value chains. He holds a Bachelor of Science in Food Science and Technology from Makerere University and is currently pursuing a postgraduate diploma in monitoring and evaluation at Uganda Management Institute.

With practical experience in quality systems and a deep understanding of food value chains, Jaspher brings a systems-thinking approach to food security, safety, and resilience.`,
        social: {
            linkedin: "https://www.linkedin.com/in/jaspher-ekwire-3a9a34170?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/share/18eWKhnbCL/",
            instagram: "https://www.instagram.com/ekwirej?igsh=YzljYTk1ODg3Zg==",
        },
        aosDelay: 200,
    },
    {
        id: 4,
        name: "Akong Christine",
        title: "Community Liaison Officer",
        image: "/assets/images/christine.png",
        bio: `Akong Christine holds a Bachelor's degree in Community Psychology from Makerere University and has over five years of experience working with organizations to strengthen coordination and partnerships between communities and implementing partners. She is passionate about community empowerment, psychosocial support, and inclusive development.`,
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
            instagram: "#",
        },
        aosDelay: 220,
    },
    {
        id: 5,
        name: "Omia Emmanuel",
        title: "Agricultural Engineer and Smart Farming Specialist",
        image: "/assets/images/omia.jpg",
        bio: `Emmanuel Omia is a passionate Agricultural Engineer and emerging leader in Smart Farming Technologies. He is currently a Graduate Researcher in the Department of Smart Agricultural Systems at Chungnam National University, South Korea, where he is pursuing Integrated Masters and PhD in Agricultural Machinery Engineering.`,
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
            instagram: "#",
        },
        aosDelay: 240,
    },
    {
        id: 6,
        name: "Emma-Louise Smith",
        title: "Fundraising and Capacity Development Lead",
        image: "/assets/images/emma.jpg",
        bio: `Emma-Louise has a wealth of experience in grassroots mobilisation, resource mobilisation, and sustainable development, with a deep passion for nature-based solutions and climate justice. Her work supports young people in Karamoja to lead the way in agroecology, regenerative agriculture, and rural food systems transformation.`,
        social: {
            linkedin: "https://www.linkedin.com/in/emma-louise-smith-4b90a8209?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/emilou.smith.9",
            instagram: "https://www.instagram.com/3mmalouise_smith?igsh=YzljYTk1ODg3Zg==",
        },
        aosDelay: 260,
    },
    {
        id: 7,
        name: "Akine Wilfred",
        title: "Information Technology and Monitoring & Evaluation Lead",
        image: "/assets/images/alfred.jpg",
        bio: `Wilfred is an experienced Information Technology and Evaluation Specialist with a strong background in digital systems and data-driven program design. He leads the integration of innovative ICT solutions to strengthen monitoring, evaluation, and learning processes across the organization.`,
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
            instagram: "#",
        },
        aosDelay: 280,
    },
    {
        id: 8,
        name: "Brian Abura Oringo",
        title: "Finance and Administration Lead",
        image: "/assets/images/abura.png",
        bio: `Brian is a broadly experienced Finance and Administration expert with managerial and administrative experience in public, private and humanitarian contexts. He has good project and financial management skills and a strong commitment to driving sustainable organizational growth.`,
        social: {
            linkedin: "https://www.linkedin.com/in/brian-abura-oringo-05576824b?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/profile.php?id=61574882170431",
        },
        aosDelay: 300,
    },
    {
        id: 9,
        name: "Michael Lemu",
        title: "Agroecology and Regenerative Agriculture Master Trainer",
        image: "/assets/images/lemu.jpg",
        bio: `Michael holds a Bachelor of Science in Agriculture, majoring in Agronomy, from Makerere University. He brings deep passion and expertise in agronomy, with hands-on experience using the Resilience Design Regenerative Agriculture Toolkit to support effective extension service delivery.`,
        social: {
            linkedin: "https://www.linkedin.com/in/michael-lemu-91691a358?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "#",
        },
        aosDelay: 320,
    },
]);

const isModalOpen = ref(false);
const selectedMember = ref({});

const openModal = (member) => {
    selectedMember.value = member;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedMember.value = {};
};

onMounted(() => {
    AOS.init({
        duration: 1000,
        once: true,
    });
});
</script>
