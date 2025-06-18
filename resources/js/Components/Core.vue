<template>
    <section class="core-values-section py-12 px-4"
        :class="{  isDarkMode }" id="core-values">
        <div class="container mx-auto text-center">
            <h2 class=" title text-3xl font-bold mb-10">Our Core Values</h2>

            <!-- Cards -->
            <div class="flex flex-wrap justify-center gap-6">
                <div v-for="value in values" :key="value.id"
                    class="  card animated-card w-60 rounded-xl shadow-md p-6 transition-all duration-1000 opacity-0 translate-y-10"
                    :class="{ '': !isDarkMode, '': isDarkMode }"
                    v-scroll-reveal>
                    <div class="icon-circle bounce-animation mx-auto mb-4"
                        :class="isDarkMode ? '' : ''">
                        <i :class="value.icon" class="text-white text-2xl"></i>
                    </div>
                    <h3 class=" two text-lg font-semibold mb-2">{{ value.title }}</h3>
                    <p class=" three text-sm mb-4">{{ value.short }}</p>
                    <button @click="openModal(value)" class=" one text-sm px-4 py-2 rounded-md transition"
                        :class="isDarkMode ? 'bg-blue-600 hover:bg-blue-700 ' : ' '">
                        Read More
                    </button>
                </div>
            </div>

            <!-- Modal -->
            <div  v-if="selectedValue"
                class="   fixed inset-0   flex items-center justify-center z-50">
                <div class=" bg p-6 rounded-xl w-[90%] max-w-md relative shadow-xl"
                    :class="isDarkMode ? 'bg-gray-900 text-white' : ''">
                    <button 
    class="absolute top-2 right-2 text-xl font-bold text-gray-700 bg-white rounded-full shadow-md hover:text-red-500 hover:bg-gray-100 transition duration-300 ease-in-out w-8 h-8 flex items-center justify-center"
    @click="closeModal"
>
    &times;
</button>

                    <div class="  icon-circle bounce-animation mx-auto mb-4"
                        :class="isDarkMode ? 'bg-blue-600' : ''">
                        <i :class="selectedValue.icon" class="text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ selectedValue.title }}</h3>
                    <p>{{ selectedValue.description }}</p>
                </div>
            </div>
            
        </div>
        
    </section>
</template>

<script>
export default {
    name: "CoreValues",
    props: {
        isDarkMode: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            selectedValue: null,
            values: [
                {
                    id: 1,
                    icon: "fas fa-leaf",
                    title: "Sustainability",
                    short: "We promote farming....",
                    description:
                        "We promote farming practices that protect the environment, regenerate agriculture, and safeguard local seeds for current and future generations.  We also promote agro-ecological methods like organic composting, crop rotation, and water conservation to restore soil health and reduce dependency on harmful agro chemicals, ensuring that livelihoods and natural systems coexist and thrive for a very long time.",
                },
                {
                    id: 2,
                    icon: "fas fa-seedling",
                    title: "Biodiversity Conservation",
                    short: "We value the protection...",
                    description:
                        "We value the protection and revival of the local seeds and natural woodlands by promoting indigenous seeds multiplication and savings, agroecology and regenerative agricultural systems, and maximizing integration of traditional knowledge in biodiversity conservation. Over time, this has ensured the sustainable preservation of local genetic resources, supporting rural communities' resilience and ecological balance in the face of adverse climate change impacts and external agricultural pressures from the increasing hybrid seeds dealers in the region.",
                },
                {
                    id: 3,
                    icon: "fas fa-users-cog",
                    title: "Community Empowerment",
                    short: "Wth our holistic training...",
                    description:
                        "With our holistic training, mentorship, and leadership curricular— targeting the youth and women, alongside local leaders. Our work continues to build local capacity in agroecology, advocacy, and food systems, providing communities with the tools, voice, and confidence to make informed decisions about their food systems, land, and future.",
                },
                {
                    id: 4,
                    icon: "fas fa-home",
                    title: "Community-Centered",
                    short: "All our initiatives are...",
                    description:
                        "All our initiatives are rooted in the lived realities and priorities of the rural communities. Through the village policy committee, actions are taken based on the identified climate and conservation challenges through a more comprehensive participatory approach that builds trust and ensures relevance, ownership, and sustainability of all of our actions. All the innovative solutions are designed and implemented by the communities themselves. ",
                },
                {
                    id: 5,      
                    icon: "fas fa-lightbulb",
                    title: "Innovation",
                    short: "We work to bridge local....",
                    description:
                        "We work to bridge local conservation knowledge with modern science while embracing creative, locally-adapted solutions to challenges in agriculture, food insecurity, climate action, and youth unemployment. We use a community centered model that drives policy actions through the village policy and implementation steering committee to highly scalable conservation Initiatives, led by the local people themselves.",
                },
            ],
        };
    },
    methods: {
        openModal(value) {
            this.selectedValue = value;
        },
        closeModal() {
            this.selectedValue = null;
        },
    },
    directives: {
        scrollReveal: {
            mounted(el) {
                el.style.transition = "all 1s ease";
                const observer = new IntersectionObserver(
                    ([entry]) => {
                        if (entry.isIntersecting) {
                            el.classList.remove("opacity-0", "translate-y-10");
                            el.classList.add("opacity-100", "translate-y-0");
                            observer.unobserve(el);
                        }
                    },
                    { threshold: 0.2 }
                );
                observer.observe(el);
            },
        },
    },
};
</script>

<style scoped>

.butt{
    background-color: color;
}

.bg{
     background-color: #ecfdf5;
}

body.dark-theme-body .bg {
    background-color: #222;
    border: 1px solid #235620;

   
}

.title{
    color:#235620;
    font-size: 30px;
    font-weight: bold;
    padding-bottom: 22px;
}

body.dark-theme-body .title {
    color: white;

   
}
.core-values-section {
   background-color: white;
}

body.dark-theme-body .core-values-section {
    background-color: #222;

   
}

.animated-card{
    background-color:#ecfdf5;
    border: 1px solid #235620;
}

body.dark-theme-body .animated-card {
    background-color: #222;
    border: 2px solid #235620;


}

.bg-light {
    background-color: #f8f9fa;
}

.icon-circle{
    background-color: #235620;
}

.bg-dark {
    background-color: #121212;
}


.one{
    background-color: #235620;
    border-radius: 5px;
    color: white;
    font-size: 16px;
    font-weight: bold;
}

.one:hover {
    background-color: white;
    color: #235620;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Adds a soft shadow */
}


body.dark-theme-body .one {
    background-color: #222;
    border: 2px solid #235620;
   


}

body.dark-theme-body .one:hover {
    background-color: white;
    border: 2px solid #235620;
   


}



body.dark-theme-body .three {
   color: white;


}

.two{
    font-size: 23px;
}

body.dark-theme-body .two {
   color: white;


}

/* Card animation */
.animated-card {
    will-change: transform, opacity;
}

/* Icon */
.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Icon bounce animation */
.bounce-animation {
    animation: bounce 2s infinite ease-in-out;
}

@keyframes bounce {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-8px);
    }
}
</style>
