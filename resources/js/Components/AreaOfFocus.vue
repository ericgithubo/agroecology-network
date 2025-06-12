<script setup>
import { onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";

import "bootstrap/dist/css/bootstrap.min.css";
import "@fortawesome/fontawesome-free/css/all.min.css";

onMounted(() => {
    AOS.init({
        duration: 1000,
        once: true,
    });
});
</script>

<template>
    <section
        class="programs-section py-5"
        :class="{ 'dark-theme-footer': isDarkMode }"
    >
        <div class="container text-center">
            <h2 class="section-title mb-3">Our Focus Areas</h2>
            <p class="section-subtitle mb-5">
                We are committed to empowering communities through impactful
                programs.
            </p>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up">
                    <div class="program-card">
                        <i class="fas fa-seedling program-icon"></i>
                        <h5 class="program-title">Agroecological Farming</h5>
                        <p class="program-description">
                            Promoting ecologically sustainable agriculture.
                        </p>
                    </div>
                </div>

                <div
                    class="col-md-6 col-lg-3"
                    data-aos="fade-up"
                    data-aos-delay="100"
                >
                    <div class="program-card">
                        <i class="fas fa-leaf program-icon"></i>
                        <h5 class="program-title">Biodiversity Conservation</h5>
                        <p class="program-description">
                            Protecting native seeds, species, and ecosystems.
                        </p>
                    </div>
                </div>

                <div
                    class="col-md-6 col-lg-3"
                    data-aos="fade-up"
                    data-aos-delay="200"
                >
                    <div class="program-card">
                        <i class="fas fa-graduation-cap program-icon"></i>
                        <h5 class="program-title">Environmental Education</h5>
                        <p class="program-description">
                            Raising awareness about ecological balance.
                        </p>
                    </div>
                </div>

                <div
                    class="col-md-6 col-lg-3"
                    data-aos="fade-up"
                    data-aos-delay="300"
                >
                    <div class="program-card">
                        <i class="fas fa-hands-helping program-icon"></i>
                        <h5 class="program-title">Youth Empowerment</h5>
                        <p class="program-description">
                            Training rural young farmers and environmental leaders.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f0f2f5;
}

.programs-section {
    background: linear-gradient(to bottom, #ecfdf5, #ffffff);
}

body.dark-theme-body .programs-section {
    background: linear-gradient(to right, #222, #222);
}

.section-title {
    font-size: 30px;
    font-weight: bold;
    color: #235620;
}

body.dark-theme-body .section-title {
    color: white;
}

.section-subtitle {
    color: black;
    font-size: 18px;
}

body.dark-theme-body .section-subtitle {
    color: white;
}

.program-card {
    background: #ffffff;
    border-left: 3px solid #235620;
    border-radius: 12px;
    padding: 30px 20px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
}

body.dark-theme-body .program-card {
    background-color: #222;
    border: 2px solid #235620;
}

.program-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.program-icon {
    font-size: 2.8rem;
    color: #235620;
    margin-bottom: 15px;
}

.program-title {
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 10px;
    color: #235620;
}

body.dark-theme-body .program-title {
    color: white;
}

.program-description {
    font-size: 0.95rem;
    color: black;
}

body.dark-theme-body .program-description {
    color: white;
}

@media (max-width: 767px) {
    .program-card {
        margin-bottom: 1.5rem;
    }
}
</style>
