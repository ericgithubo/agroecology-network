<template>
    <div :class="['landing-container', { 'dark-theme': isDarkTheme }]">
        <div class="main-content">
            <div class="text-section" ref="textSection">
                <h1>
                    Rural Agroecology<br />
                    Network
                </h1>
                <p>“Building Rural Resilience”</p>
                <div class="button-group">
                    <!--
                    <a href="#" class="download-btn">Donate to us</a>
                    <a href="#" class="download-btn">❤️ Donate to us</a>
                -->
                    <router-link to="/donate" class="download-btn">
                        <i
                            style="font-size: 20px"
                            class="fas fa-heart green-heart"
                        ></i>
                        Donate to us
                    </router-link>

                    <a href="#" class="story-btn">Watch Our Story</a>
                </div>
            </div>
            <div class="image-sec" ref="imageSection">
                <img
                    src="/public/assets/images/bush.jpg"
                    alt="Farmers Market"
                />
            </div>
        </div>

        <div class="achievements-cards-inline">
            <div
                class="achievement-card"
                v-for="(achievement, index) in achievements"
                :key="index"
                :ref="(el) => (achievementRefs[index] = el)"
            >
                <i :class="[achievement.icon, 'icon']"></i>
                <h3>{{ achievement.value }}</h3>
                <p>{{ achievement.text }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";

const isDarkTheme = ref(true);

const textSection = ref(null);
const imageSection = ref(null);
const achievementRefs = ref([]);

const achievements = [
    { icon: "fas fa-users", value: "5000+", text: "Farmers Trained" },
    {
        icon: "fas fa-tree",
        value: "12000+",
        text: "Indigenous Trees Regenerated",
    },
    { icon: "fas fa-comments", value: "50+", text: "Dialogue Sessions Held" },
    {
        icon: "fas fa-hand-holding-heart",
        value: "15000+",
        text: "Farming Households Supported",
    },
];

const observer = ref(null);

const animateOnScroll = () => {
    observer.value = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("fade-in");
                } else {
                    entry.target.classList.remove("fade-in");
                }
            });
        },
        { threshold: 0.1 }
    );

    if (textSection.value) observer.value.observe(textSection.value);
    if (imageSection.value) observer.value.observe(imageSection.value);
    achievementRefs.value.forEach((card) => {
        if (card) observer.value.observe(card);
    });
};

onMounted(() => {
    animateOnScroll();
});

onUnmounted(() => {
    if (observer.value) {
        observer.value.disconnect();
    }
});
</script>

<style scoped>
.fade-in {
    opacity: 1 !important;
    transform: translateY(0) !important;
}

.text-section,
.image-sec,
.achievement-card {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.landing-container {
    display: flex;
    background-color: #235620;
    color: white;
    margin-top: 91px;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    padding: 60px 10%;
    min-height: 65vh;
    box-sizing: border-box;
    position: relative;
    flex-wrap: wrap;
}

.main-content {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    margin-bottom: 40px;
}

.text-section {
    flex: 1;
    padding-right: 40px;
}

.text-section h1 {
    font-size: 55px;
    font-weight: bolder;
    margin-bottom: 20px;
}

.text-section p {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 30px;
}

.button-group {
    display: flex;
    gap: 15px;
}

.button-group a {
    text-decoration: none;
    padding: 14px 28px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 1.1em;
    transition: background-color 0.3s ease;
}

.download-btn {
    background-color: #fff;
    color: #235620;
    font-weight: bold;
}

.download-btn:hover {
    border: 2px solid white;
    background-color: #235620;
    color: white;
}

.story-btn {
    border: 2px solid white;
    color: #fff;
}

.story-btn:hover {
    background-color: white;
    color: #235620;
}

.image-sec {
    flex: 1;
    text-align: center;
    max-width: 60%;
    border-radius: 95px;
}

.image-sec img {
    max-width: 100%;
    height: auto;
    border-radius: 5px;
    display: block;
    margin: 0 auto;
}

.achievements-cards-inline {
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
}

.achievement-card {
    background: #c9dec7;
    color: #235620;
    padding: 8px;
    border-radius: 5px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
    flex: 0 0 auto;
    width: 140px;
    height: 110px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
}

.achievement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.achievement-card .icon {
    font-size: 1.6em;
    margin-bottom: 3px;
    color: #235620;
}

.achievement-card h3 {
    font-size: 1.1em;
    margin-bottom: 2px;
    font-weight: bolder;
    color: black;
}

.achievement-card p {
    font-size: 0.8em;
    line-height: 1.1;
    color: #235620;
}

@media (max-width: 992px) {
    .main-content {
        flex-direction: column;
        margin-bottom: 30px;
    }

    .text-section {
        padding-right: 0;
        margin-bottom: 30px;
        text-align: center;
    }

    .button-group {
        justify-content: center;
    }

    .image-sec {
        order: -1;
        margin-bottom: 30px;
        max-width: 80%;
        width: 100%;
    }

    .image-sec img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .achievements-cards-inline {
        margin-top: 20px;
    }

    .achievement-card {
        width: calc(50% - 10px);
        height: 100px;
        flex-grow: 0;
        flex-shrink: 0;
        max-width: 200px;
    }
}

@media (max-width: 576px) {
    .landing-container {
        padding: 20px 5%;
        min-height: auto;
    }

    .text-section h1 {
        font-size: 2.2em;
    }

    .text-section p {
        font-size: 1.2em;
    }

    .image-sec {
        max-width: 95%;
        width: 100%;
        margin-bottom: 20px;
        border-radius: 50px;
    }

    .image-sec img {
        width: 100%;
        height: auto;
        max-height: 280px;
        object-fit: contain;
        border-radius: 10px;
    }

    .achievements-cards-inline {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        justify-items: center;
    }

    .achievement-card {
        width: 100%;
        max-width: 160px;
        height: 90px;
        padding: 6px;
        font-size: 0.9em;
    }

    .achievement-card .icon {
        font-size: 1.3em;
    }

    .achievement-card h3 {
        font-size: 1em;
    }

    .achievement-card p {
        font-size: 0.75em;
    }
}
</style>
