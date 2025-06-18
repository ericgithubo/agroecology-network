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
            aosAnimation: "fade-right",
            isDarkMode: false,
        };
    },
    mounted() {
        AOS.init({
            duration: 1000,
            once: true,
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    this.aosAnimation =
                        entry.boundingClientRect.left > 0
                            ? "fade-right"
                            : "fade-left";
                    entry.target.setAttribute("data-aos", this.aosAnimation);
                    AOS.refresh();
                    observer.unobserve(entry.target);
                }
            });
        });

        const section = document.querySelector(".christ-care-section");
        if (section) {
            observer.observe(section);
        }
    },
};
</script>
<template>
    <div>
        <section
            :class="{ 'dark-theme-events': isDarkMode }"
            style="background-image: url('/assets/images/gard.jpeg')"
            class="landing-section"
        >
            <div class="overlay"></div>
            <div class="landing-content">
                <h1>About Us</h1>
            </div>
        </section>

        <section class="christ-care-section" :data-aos="aosAnimation">
            <div class="ccc-text">
                <h2>Rural Agroecology Network</h2>
                <p class="ccc-paragraph">
                    Rural Agroecology Network is a grassroots, Youth-Led
                    nonprofit organization and a member of the Agroecology
                    Coalition dedicated to promoting sustainable agriculture,
                    environmental protection, and biodiversity conservation
                    within the rural communities of...
                </p>
                <button
                    type="button"
                    class="btn-ccc"
                    data-bs-toggle="modal"
                    data-bs-target="#cccModal"
                >
                    Read More
                </button>
            </div>
            <div class="ccc-image">
                <img
                    src="/public/assets/images/about.jpg"
                    alt="Christ Care Clinic"
                />
            </div>
        </section>

        <div
            class="modal fade"
            id="cccModal"
            tabindex="-1"
            aria-labelledby="cccModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div
                    class="modal-content"
                    :class="{ 'dark-theme': isDarkMode }"
                >
                    <div class="modal-header">
                        <h5 class="modal-title" id="cccModalLabel">
                            BACKGROUND OF THE ORGANIZATION
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div
                        class="modal-body"
                        :class="{ 'dark-theme': isDarkMode }"
                        style="white-space: pre-line"
                    >
                        Rural Agroecology Network is a grassroots, Youth-Led
                        nonprofit organization and a member of the Agroecology
                        Coalition dedicated to promoting sustainable
                        agriculture, environmental protection, and biodiversity
                        conservation within the rural communities of Karamoja,
                        Northeastern Uganda. It focuses on empowering local
                        farmers through the adoption of best agroecological
                        practices that enhance resilience, food Security, and
                        Livelihoods.

                        <h3 class="modal-h3">Our Story</h3>
                        In 2022, the Rural Agroecology Network was born out of a
                        pressing need to tackle widespread environmental
                        destruction and heavy reliance on hybrid seeds by its
                        rural communities. Initiated by 3 young people all below
                        the age of 29 with a strong passion and desire to
                        restore traditional agricultural practices that are in
                        harmony with nature. The commitment was awakened by the
                        urgent need to transform the Karamoja agricultural and
                        environmental landscape. To address this, we have
                        aligned ourselves with a core mission to promote
                        sustainable agriculture, environmental protection, and
                        biodiversity conservation in one of Uganda’s most
                        vulnerable regions. Today, we stand with farmers to
                        reclaim indigenous knowledge, conserve biodiversity, and
                        foster community-driven climate solutions. For more than
                        4 decades, Karamoja has been in the headlines for the
                        highest food insecurity, malnutrition, and chronic
                        poverty, worsened by the climate change crisis due to:

                        <ul style="padding-top: 25px">
                            <li>
                                ▪ Prolonged dry spells which make traditional
                                agriculture nearly impossible without
                                innovation.
                            </li>

                            <li>
                                ▪ High levels of food insecurity, where many
                                households cannot access or afford nutritious
                                meals, leaving more than 44% of its children
                                below five years affected by chronic acute
                                malnutrition.
                            </li>

                            <li>
                                ▪ Environmental degradation, widespread
                                deforestation fueled by commercial charcoal
                                burning as a means of survival, including soil
                                erosion and loss of indigenous biodiversity.
                            </li>

                            <li>
                                ▪ Economic marginalization, especially for women
                                and youth, who often lack opportunities for
                                stable livelihoods. Since our start, we continue
                                to mobilize local farmers, women’s groups, and
                                youth to spearhead a movement rooted in
                                agroecological and food systems transformation.
                            </li>
                        </ul>

                        <h3 class="modal-h3">With these devastating crises, our work is building;</h3>

                        <ul>
                            <li>
                                <span class="modal-span"
                                    >1. Biodiversity Conservation: </span
                                >We promote indigenous and climate-resilient
                                crop varieties through community-led seed saving
                                programs. This helps preserve traditional
                                knowledge, ensures access to diverse seeds, and
                                reduces dependence on hybrid seeds promoted in
                                thought and not in reality for their high yields
                                and fast maturity.
                            </li>

                            <li>
                                <span class="modal-span"
                                    >2. Environmental Conservation:</span
                                >
                                Our activities focus on restoring soil
                                fertility, reforestation, and climate-smart
                                farming practices that revitalize degraded lands
                                and enhance water retention in Karamoja's harsh
                                semi-arid climate.
                            </li>

                            <li>
                                <span class="modal-span"
                                    >3. Food Security and Livelihoods: </span
                                >We provide hands-on training in composting,
                                organic pest control, permaculture, and food
                                safety. By empowering communities with
                                practical, low-cost techniques, we improve crop
                                yields and nutrition while enabling
                                environmentally friendly income-generating
                                activities.
                            </li>
                        </ul>
                    </div>
                    <div
                        class="modal-footer"
                        :class="{ 'dark-theme': isDarkMode }"
                    >
                        <button
                            type="button"
                            class="btn modal-btn"
                            data-bs-dismiss="modal"
                        >
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <Where />
        <kk />
        <Services />
        <HowWeWork />
    </div>
</template>
<style scoped>
.modal-header {
    background-color: #235620;
    color: white;
    text-align: center;
}

.modal-body {
    background-color: #ecfdf5;
    font-size: 18px;
}

body.dark-theme-body .modal-body {
    background-color: #222;
    color: white;
}

.modal-h3 {
    color: #235620;
    font-weight: bold;
    font-size: 30px;
    padding-top: 20px;
}

.modal-span {
    color: #235620;
    font-weight: bold;
    font-size: 20px;
}

.modal-btn {
    background-color: #235620;
    color: white;
}

.christ-care-section {
    max-width: 1100px;
    margin: 60px auto;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
}

.ccc-text {
    flex: 1 1 450px;
    color: #1a1a1a;
    padding: 20px;
}

.ccc-text h2 {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 1rem;
    color: #235620;
    letter-spacing: 0.05em;
}

body.dark-theme-body .ccc-text h2 {
    color: white;
}

.ccc-paragraph {
    font-size: 1.1rem;
    line-height: 1.6;
    color: black;
    margin-bottom: 2rem;
    max-height: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
}

body.dark-theme-body .ccc-paragraph {
    color: white;
}
.btn-ccc {
    border: 1px solid white;
    background-color: #235620;

    font-weight: 600;
    padding: 12px 36px;
    font-size: 1.1rem;
    border-radius: 6px;
    color: white;
    transition: background 0.3s ease;
    cursor: pointer;
}

body.dark-theme-body .btn-ccc {
    background-color: #222;
    color: white;
    border: 1px solid #235620;
}

.btn-ccc:hover,
.btn-ccc:focus {
    background-color: white;
    border: 1px solid #235620;
    color: #235620;
    outline: none;
}

body.dark-theme-body .btn-ccc:hover {
    background: linear-gradient(45deg, white, white);
    color: #235620;
}

.ccc-image {
    flex: 1 1 450px;
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgb(0 0 0 / 0.15);
    max-height: 350px;
}

.ccc-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
    border-radius: 16px;
}

.ccc-image:hover img {
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .christ-care-section {
        flex-direction: column-reverse;
        text-align: center;
    }

    .ccc-text,
    .ccc-image {
        flex: 1 1 100%;
    }

    .ccc-text h2 {
        font-size: 2rem;
    }

    .ccc-image {
        max-height: 250px;
    }
}

.landing-section {
    position: relative;
    background-size: cover;
    background-position: center;
    height: 25vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 30px;
    margin-top: 80px;

    animation: fadeIn 1.5s ease-in;
}

.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.55);
    z-index: 1;
}

.landing-content {
    position: relative;
    z-index: 2;
    color: #fff;
    padding-top: 10px;
    text-align: center;
}

.landing-content h1 {
    font-size: 40px;
    font-weight: bold;
    animation: slideDown 1s ease;
}

.tagline {
    font-weight: bold;
    font-size: 20px;
    
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
