<script>
export default {
    name: "ServicesSection",
    props: {
        isDarkMode: Boolean,
    },
    data() {
        return {
            sectionVisible: false,
        };
    },
    mounted() {
        const section = this.$el;
        const cards = section.querySelectorAll(".ercdv-service-card");

        const sectionObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting && !this.sectionVisible) {
                        this.sectionVisible = true;
                    }
                });
            },
            {
                threshold: 0.1,
            }
        );

        sectionObserver.observe(section);

        cards.forEach((card) => {
            const cardObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            card.classList.add("animate-card");
                            cardObserver.unobserve(card);
                        }
                    });
                },
                {
                    threshold: 0.2,
                }
            );
            cardObserver.observe(card);
        });
    },
};
</script>

<template>
    <section
        class="ercdv-services"
        :class="{ 'dark-theme-service': isDarkMode, visible: sectionVisible }"
    >
        <h1
            :class="{
                'dark-theme-service': isDarkMode,
                'animate-fade-down': sectionVisible,
            }"
        >
            What We Do
        </h1>
        <div
            class="ercdv-container"
            :class="{ 'dark-theme-service': isDarkMode }"
        >
            <div
                class="ercdv-service-grid"
                :class="{ 'dark-theme-service': isDarkMode }"
            >
                <div
                    class="ercdv-service-card"
                    :class="{ 'dark-theme-service': isDarkMode }"
                >
                    <i class="fas fa-seedling"></i>
                    <h3 :class="{ 'dark-theme-service': isDarkMode }">
                        Agroecology & Regenerative Agriculture
                    </h3>
                    <p :class="{ 'dark-theme-service': isDarkMode }">
                        We train farmers on agroecological principles such as
                        composting, permaculture, organic pest control, and
                        water harvesting to restore soil fertility and increase
                        productivity.
                    </p>
                </div>
                <div
                    class="ercdv-service-card"
                    :class="{ 'dark-theme-service': isDarkMode }"
                >
                    <i class="fas fa-tree"></i>
                    <h3 :class="{ 'dark-theme-service': isDarkMode }">
                        Biodiversity Conservation
                    </h3>
                    <p :class="{ 'dark-theme-service': isDarkMode }">
                        We promote the preservation of indigenous seeds and
                        climate-resilient crops through seed saving,
                        community-managed seed banks, and local seed fairs.
                    </p>
                </div>
                <div
                    class="ercdv-service-card"
                    :class="{ 'dark-theme-service': isDarkMode }"
                >
                    <i class="fas fa-recycle"></i>
                    <h3 :class="{ 'dark-theme-service': isDarkMode }">
                        Environmental Protection.
                    </h3>
                    <p :class="{ 'dark-theme-service': isDarkMode }">
                        We prioritize the incorporation of the Farmer Managed
                        Natural Regeneration Approach alongside the Resilience
                        Design Regenerative Agriculture Approach.
                    </p>
                </div>
                <div
                    class="ercdv-service-card"
                    :class="{ 'dark-theme-service': isDarkMode }"
                >
                    <i class="fas fa-wheat-awn"></i>
                    <h3 :class="{ 'dark-theme-service': isDarkMode }">
                        Food security & Livelihoods
                    </h3>
                    <p :class="{ 'dark-theme-service': isDarkMode }">
                        We Prioritize the production of crops that are supportive to the environment, while providing key nutrients required for good health and livelihoods
                    </p>
                </div>
                <div
                    class="ercdv-service-card"
                    :class="{ 'dark-theme-service': isDarkMode }"
                >
                    <i class="fas fa-book"></i>
                    <h3 :class="{ 'dark-theme-service': isDarkMode }">
                        School Feeding Programme
                    </h3>
                    <p :class="{ 'dark-theme-service': isDarkMode }">
                        At the moment, we are working with Alerek Primary School in Abim district, Providing Agroecology and Regenerative Agriculture Training for School Going children through the School's Agroecological Gardens
                    </p>
                </div>
                <!--
                <div
                    class="ercdv-service-card"
                    :class="{ 'dark-theme-service': isDarkMode }"
                >
                    <i class="fas fa-flask"></i>
                    <h3 :class="{ 'dark-theme-service': isDarkMode }">
                        Research
                    </h3>
                    <p :class="{ 'dark-theme-service': isDarkMode }">
                        We conduct research on SCD to inform policy and improve
                        interventions.
                    </p>
                </div>
            --></div>
        </div>
    </section>
</template>

<style scoped>
.ercdv-services {
    text-align: center;
    margin-top: 0px;
    padding: 60px 0;
    background-color: #235620;
    color: #fff;
    opacity: 0;
    transition: background-color 0.3s ease, color 0.3s ease,
        opacity 0.5s ease-out;
}

.ercdv-services.visible {
    opacity: 1;
}

body.dark-theme-body .ercdv-services {
    background: linear-gradient(to top, #222, #222);
    color: white;
}

.ercdv-services h1 {
    font-size: 30px;
    font-family: "poppins", sans-serif;
    font-weight: bold;
    margin-bottom: 25px;
    color: white;
    transform: translateY(-30px);
    opacity: 0;
    transition: color 0.3s ease, transform 0.5s ease-out 0.2s,
        opacity 0.5s ease-out 0.2s;
}

.ercdv-services.visible h1.animate-fade-down {
    transform: translateY(0);
    opacity: 1;
}

body.dark-theme-body .ercdv-services h1 {
    color: white;
}

.ercdv-container {
    max-width: 1000px;
    margin: auto;
    padding: 0 20px;
}

.ercdv-service-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px 0;
}

.ercdv-service-card {
    background: #235620;
    border: 1px solid white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    padding: 20px;
    text-align: left;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    height: 250px;
    overflow: hidden;
    opacity: 0;
    transform: translateY(30px);
}

.ercdv-service-card.animate-card {
    opacity: 1;
    transform: translateY(0);
    transition-delay: 0.1s;
    transition-duration: 0.5s;
    transition-timing-function: ease-out;
}

.ercdv-service-grid > .ercdv-service-card:nth-child(1) {
    transition-delay: 0.2s;
}
.ercdv-service-grid > .ercdv-service-card:nth-child(2) {
    transition-delay: 0.3s;
}
.ercdv-service-grid > .ercdv-service-card:nth-child(3) {
    transition-delay: 0.4s;
}
.ercdv-service-grid > .ercdv-service-card:nth-child(4) {
    transition-delay: 0.5s;
}
.ercdv-service-grid > .ercdv-service-card:nth-child(5) {
    transition-delay: 0.6s;
}
.ercdv-service-grid > .ercdv-service-card:nth-child(6) {
    transition-delay: 0.7s;
}

body.dark-theme-body .ercdv-service-card {
    background: linear-gradient(to top, #222, #222);
    border: 1px solid yello;
    color: #235620;
    box-shadow: 0 5px 15px rgba(255, 0, 0, 0.1);
}

body.dark-theme-body .ercdv-service-card.animate-card {
    border-color: #235620;
    color: whitesmoke;
    box-shadow: 0 8px 20px rgba(255, 255, 255, 0.15);
}

.ercdv-service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.ercdv-service-card i {
    font-size: 2rem;
    color: white;
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 50%;
    transition: transform 0.3s ease-in-out, background-color 0.3s ease-in-out,
        color 0.3s ease-in-out;
}

body.dark-theme-body .ercdv-service-card i {
    color: #235620;
    background-color: transparent;
}

.ercdv-service-card:hover i {
    transform: rotate(360deg);
    background-color: white;
    color: #235620;
}

body.dark-theme-body .ercdv-service-card:hover i {
    background-color: white;
    color: #235620;
}

.ercdv-service-card h3 {
    font-size: 20px;
    font-family: "poppins", sans-serif;
    color: white;
    margin-bottom: 8px;
}

body.dark-theme-body .ercdv-service-card h3 {
    background: linear-gradient(to top, #222, #222);
    color: whitesmoke;
}

.ercdv-service-card p {
    font-size: 16px;
    font-family: "poppins", sans-serif;
    color: whitesmoke;
    line-height: 1.3;
}

body.dark-theme-body .ercdv-service-card p {
    color: whitesmoke;
}

@media (max-width: 600px) {
    .ercdv-services h1 {
        font-size: 1.8rem;
    }

    .ercdv-service-card {
        height: auto;
    }
}
</style>
