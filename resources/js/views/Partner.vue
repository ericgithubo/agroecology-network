<script setup>
import { onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";
import partnerImage from "../../../public/assets/images/gard.jpeg";

onMounted(() => {
    AOS.init({
        duration: 1000,
        once: true,
    });
});
</script>

<template>
    <section class="volunteer-alt-section dark-theme" data-aos="slide-up">
        <div class="volunteer-img" data-aos="fade-right">
            <img
                :src="partnerImage"
                alt="Volunteer Image"
                class="rounded-lg shadow-lg"
            />
        </div>
        <div
            class="volunteer-text text-center text-md-start"
            data-aos="fade-left"
        >
            <h2 class="dark-theme-text-primary mb-4">Join Our Community</h2>
            <p class="text-secondary dark-theme-text-secondary mb-5">
                Become a volunteer and be part of a movement that changes lives.
                Your passion and time can make a meaningful difference. Let's
                work together to build a sustainable food systems that benefits the most vulnerable
                persons around the world.
            </p>
            <!--<button class="volunteer-btn2">Volunteer with us</button>-->
            <a href="mailto:Info@ruralagronet.org" class="email-link">
           <button class="volunteer-btn2">Volunteer with us</button>
</a>

        </div>
    </section>
</template>

<style scoped>
.volunteer-alt-section {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    background: linear-gradient(to right, #f9f9f9, #eaf1f8);
    padding: 60px 20px;
}

body.dark-theme-body .volunteer-alt-section {
    background: linear-gradient(to right, #222, #222);
}

.volunteer-img {
    flex: 1;
    min-width: 300px;
    max-width: 600px;
    padding: 20px;
}

.volunteer-img img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.dark-theme .volunteer-img img {
    box-shadow: 0 10px 30px rgba(255, 255, 255, 0.05);
}

.volunteer-text {
    flex: 1;
    max-width: 600px;
    padding: 20px;
}

.volunteer-text h2 {
    font-size: 30px;
    font-weight: bold;
    color: #235620;
    margin-bottom: 20px;
}

body.dark-theme-body .volunteer-text h2 {
    color: white;
}

.volunteer-text p {
    font-size: 1.1rem;
    color: black;
    margin-bottom: 30px;
}

body.dark-theme-body .volunteer-text p {
    color: white;
}
.volunteer-btn2 {
    background-color: #235620;
    color: white;

    font-weight: bold;

    padding: 14px 30px;
    border-radius: 5px;
    font-size: 18px;
    font-weight: bold;

    transition: all 0.3s ease;
}

body.dark-theme-body .volunteer-btn2 {
    background-color: #222;
    color: white;
    border: 2px solid #235620;
}

.volunteer-btn2:hover {
    background-color: #0d6efd;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
}

.dark-theme .volunteer-btn2:hover {
    background-color: white;
    color: #235620;
}

@media (max-width: 768px) {
    .volunteer-alt-section {
        flex-direction: column;
        text-align: center;
    }

    .volunteer-text {
        padding: 20px;
    }
}
</style>
