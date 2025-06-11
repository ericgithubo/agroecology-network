<script>
import { ref, onMounted } from "vue";

export default {
    name: "CoreValuesSection",
    props: {
        isDarkMode: {
            type: Boolean,
            default: false,
        },
    },
    setup(props) {
        const sectionVisible = ref(false);

        const values = [
            {
                id: "sustainability",
                icon: "fas fa-leaf",
                title: "Sustainability",
                description:
                    "Ensuring long-term environmental health and resource conservation.",
            },
            {
                id: "biodiversity",
                icon: "fas fa-seedling",
                title: "Biodiversity Conservation",
                description:
                    "Protecting diverse ecosystems and species for future generations.",
            },
            {
                id: "community",
                icon: "fas fa-users-cog",
                title: "Community Empowerment",
                description:
                    "Enabling communities to take control of their development and well-being.",
            },
            {
                id: "center",
                icon: "fas fa-home",
                title: "Community Center",
                description:
                    "Providing a space for learning, collaboration, and support.",
            },
            {
                id: "innovation",
                icon: "fas fa-lightbulb",
                title: "Innovation",
                description:
                    "Fostering creativity and new solutions to challenges.",
            },
        ];

        onMounted(() => {
            const section = document.querySelector(".core-values-section");
            if (section) {
                const sectionObserver = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting && !sectionVisible.value) {
                                sectionVisible.value = true;
                                sectionObserver.unobserve(section);
                            }
                        });
                    },
                    { threshold: 0.1 }
                );
                sectionObserver.observe(section);
            }
        });

        return {
            values,
            sectionVisible,
        };
    },
};
</script>

<template>
    <section
        class="core-values-section"
        :class="{
            'dark-theme-core-values-section': isDarkMode,
            visible: sectionVisible,
        }"
    >
        <h2
            :class="{
                'dark-theme-text': isDarkMode,
                'animate-fade-in-down': sectionVisible,
            }"
        >
            Our Core Values
        </h2>
        <p
            :class="{
                'dark-theme-text-secondary': isDarkMode,
                'animate-fade-in': sectionVisible,
            }"
        >
            We are driven by principles that guide our mission to create a
            sustainable and empowered community. Our core values reflect our
            commitment to the environment, innovation, and collective growth.
        </p>
        <div class="core-values-container">
            <div
                v-for="(value, index) in values"
                :key="value.id"
                class="value-item"
                :class="{ 'animate-icon-item': sectionVisible }"
                :style="{ 'transition-delay': index * 100 + 'ms' }"
            >
                <div class="icon-wrapper">
                    <i
                        :class="[value.icon, { 'dark-theme-icon': isDarkMode }]"
                    ></i>
                </div>
                <h3 :class="{ 'dark-theme-text': isDarkMode }">
                    {{ value.title }}
                </h3>
                <p :class="{ 'dark-theme-text-secondary': isDarkMode }">
                    {{ value.description }}
                </p>
            </div>
        </div>
    </section>
</template>

<style scoped>
.core-values-section {
    padding: 60px 20px;
    text-align: center;
    background-color: #235620;
    overflow: hidden;
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out,
        background-color 0.3s ease;
}

body.dark-theme-body .core-values-section {
    background-color: #222;
}

.core-values-section.visible {
    opacity: 1;
    transform: translateY(0);
}

.core-values-section h2 {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 10px;
    color: white;
    transform: translateY(-30px);
    opacity: 0;
    transition: transform 0.8s ease-out 0.2s, opacity 0.8s ease-out 0.2s,
        color 0.3s ease;
}

.core-values-section h2.animate-fade-in-down {
    transform: translateY(0);
    opacity: 1;
}

.core-values-section p {
    font-size: 1.1em;
    max-width: 700px;
    margin: 0 auto 40px;
    color: white;
    opacity: 0;
    transition: opacity 0.8s ease-out 0.4s, color 0.3s ease;
}

.core-values-section p.animate-fade-in {
    opacity: 1;
}

h3 {
    color: white;
}

.core-values-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-top: 30px;
}

.value-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    width: 220px;
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.value-item.animate-icon-item {
    opacity: 1;
    transform: translateY(0);
}

.icon-wrapper {
    width: 70px;
    height: 70px;
    background-color: #f0f0f0;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 15px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

.value-item i {
    font-size: 2.8rem;
    color: #235620;
    animation: continuousBounce 2s infinite;
}

@keyframes continuousBounce {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-8px);
    }
}

.value-item h3 {
    font-size: 1.3rem;
    margin-bottom: 8px;
    color: white;
    transition: color 0.3s ease;
}

.value-item p {
    font-size: 1rem;
    line-height: 1.5;
    color: #555;
    transition: color 0.3s ease;
}

@media (max-width: 768px) {
    .value-item {
        width: 45%;
    }
}

@media (max-width: 480px) {
    .value-item {
        width: 100%;
        max-width: 250px;
    }
    .core-values-section h2 {
        font-size: 2em;
    }
    .core-values-section p {
        font-size: 1em;
    }
}
</style>
