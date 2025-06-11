<template>
    <section
        :class="{ 'dark-theme-events': isDarkMode }"
        style="background-image: url('/assets/images/koti.png')"
        class="landing-section"
    >
        <div class="overlay"></div>
        <div class="landing-content">
            <h1>Our Team Section</h1>
            <!-- <p style="font-weight: bold; color: red">
                    "Leave No One Behind"
                </p>-->
        </div>
    </section>

    <section class="team-section">
        <h2>Meet Our Team</h2>
        <p>Dedicated professionals working together to achieve excellence.</p>

        <div class="team-cards">
            <div
                class="team-card"
                v-for="member in teamMembers"
                :key="member.id"
                data-aos="fade-up"
                :data-aos-delay="member.aosDelay"
            >
                <img :src="member.image" :alt="member.name" />
                <h3>{{ member.name }}</h3>
                <p>{{ member.title }}</p>
                <div class="social-icons">
                    <a
                        v-if="member.social.linkedin"
                        :href="member.social.linkedin"
                        ><i class="fab fa-linkedin-in"></i
                    ></a>
                    <a
                        v-if="member.social.twitter"
                        :href="member.social.twitter"
                        ><i class="fab fa-twitter"></i
                    ></a>
                    <a
                        v-if="member.social.facebook"
                        :href="member.social.facebook"
                        ><i class="fab fa-facebook-f"></i
                    ></a>
                    <a v-if="member.social.github" :href="member.social.github"
                        ><i class="fab fa-github"></i
                    ></a>
                </div>
                <button class="view-profile-btn" @click="openModal(member)">
                    View Profile
                </button>
            </div>
        </div>

        <div v-if="isModalOpen" class="modal" @click.self="closeModal">
            <div class="modal-content">
                <span class="close" @click="closeModal">&times;</span>
                <h2>{{ selectedMember.name }}</h2>
                <p>{{ selectedMember.bio }}</p>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";

const teamMembers = ref([
    {
        id: 1,
        name: "Alex",
        title: "CEO & Founder",
        image: "/assets/images/landing.jpg",
        bio: "As the CEO & Founder, Sarah leads our company's vision and strategy with over 15 years of experience in the industry.",
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
        },
        aosDelay: 0,
    },
    {
        id: 2,
        name: "Alex",
        title: "Tech Lead",
        image: "/assets/images/landing.jpg",
        bio: "Michael drives innovation and technical excellence in all our projects, ensuring top-notch solutions for our clients.",
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
        },
        aosDelay: 100,
    },
    {
        id: 3,
        name: "Alex",
        title: "Marketing Specialist",
        image: "/assets/images/landing.jpg",
        bio: "Emily crafts compelling marketing strategies that connect us with our audience and drive growth.",
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
        },
        aosDelay: 200,
    },
    {
        id: 4,
        name: "Alex",
        title: "Product Designer",
        image: "/assets/images/landing.jpg",
        bio: "David brings our ideas to life with user-centered designs that are both functional and beautiful.",
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
        },
        aosDelay: 300, // Delay for animation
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

<style scoped>
.landing-section {
    position: relative;
    background-size: cover;
    background-position: center;
    height: 25vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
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
    color: red;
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

body.dark-theme-body .main-content2 {
    background-color: #222;
    color: red;
}

.team-section {
    margin-top: 303px;
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
    text-align: center;
}

.team-section h2 {
    font-size: 30px;
    font-weight: bold;
    margin-top: 30px;
    margin-bottom: 8px;
    color: #235620;
}

body.dark-theme-body .team-section h2 {
    color: white;
}

.team-section p {
    font-size: 1.1em;
    margin-bottom: 40px;
    color: #555;
}

.team-cards {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.team-card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 250px;
    padding: 20px;
    transition: transform 0.3s;

    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

body.dark-theme-body .team-card {
    background-color: #222;
    border: 1px solid #235620;
}

.team-card:hover {
    transform: translateY(-5px);
}

.team-card img {
    border-radius: 50%;
    width: 100px;
    height: 100px;
    padding-left: 1px;
    object-fit: cover;
    margin-bottom: 15px;
}

.team-card h3 {
    margin: 10px 0 5px;
    font-size: 1.2em;
}

.team-card p {
    font-size: 0.9em;
    color: #777;
    margin-bottom: 15px;
}

.social-icons {
    margin-bottom: 15px;
}

.social-icons a {
    margin: 0 5px;
    color: #235620;
    text-decoration: none;
    font-size: 1.2em;
    transition: color 0.3s;
}

body.dark-theme-body .social-icons a {
    color: white;
}

.social-icons a:hover {
    color: #218838;
}

.view-profile-btn {
    margin-top: auto;
    padding: 8px 16px;
    background-color: #235620;
    font-weight: bold;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.view-profile-btn:hover {
    border: 1px solid #235620;
    background-color: white;
    color: #235620;
}

.modal {
    display: flex;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5);
    align-items: center;
    justify-content: center;
}

.modal-content {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 80%;
    max-width: 500px;
    position: relative;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.close {
    color: #aaa;
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
}

@media (max-width: 600px) {
    .team-cards {
        flex-direction: column;
        align-items: center;
    }
}
</style>
