<template>
    <section
        class="accordion-container"
        :class="{ 'dark-theme': isDark }"
        data-aos="fade-up"
    >
        <h2>Our Mission, Vision & Commitment</h2>
        <!--
    <p class="description">
      We are dedicated to fostering sustainable development, empowering communities,
      and promoting gender equality to build a better future for all.
    </p>
  -->

        <div
            v-for="(item, index) in items"
            :key="index"
            class="accordion-item"
            data-aos="fade-up"
            data-aos-delay="100"
        >
            <div
                class="accordion-header"
                :class="{ open: openIndex === index }"
                @click="toggle(index)"
            >
                <i :class="item.icon"></i>
                {{ item.title }}
                <span>{{ openIndex === index ? "▲" : "▼" }}</span>
            </div>
            <div class="accordion-body" :class="{ show: openIndex === index }">
                <p>{{ item.content }}</p>
            </div>
        </div>
    </section>
</template>

<script>
import AOS from "aos";
import "aos/dist/aos.css";

export default {
    name: "AccordionFAQ",
    data() {
        return {
            openIndex: null,
            isDark: false,
            items: [
                {
                    title: "Our Mission",
                    icon: "fas fa-bullseye",
                    content:
                        "To empower rural communities by promoting biodiversity conservation, enhancing environmental restoration, and improving food security through sustainable agroecological practices that foster resilience, nutrition, and economic well-being.",
                },
                {
                    title: "Our Vision",
                    icon: "fas fa-eye",
                    content:
                        "A resilient rural community where biodiversity thrives, ecosystems are restored, and farmers achieve sustainable livelihoods through agroecological practices.",
                },
                {
                    title: "Gender Equality",
                    icon: "fas fa-venus-mars",
                    content:
                        "We prioritize the inclusion of women and youth in all our initiatives, ensuring gender-responsive programming that empowers rural women and youths as stewards of the land and agents of change.",
                },
            ],
        };
    },
    mounted() {
        AOS.init({ duration: 800 });
    },
    methods: {
        toggle(index) {
            this.openIndex = this.openIndex === index ? null : index;
        },
    },
};
</script>

<style scoped>
.accordion-container {
    max-width: 900px;
    margin: 60px auto;
    padding: 20px;
    border-radius: 12px;
    transition: background-color 0.3s, color 0.3s;
    background-color: white;
    color: #333;
}

body.dark-theme-body .accordion-container {
    background-color: #253328;
    color: white;
}

.accordion-container h2 {
    text-align: center;
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #235620;
}

body.dark-theme-body .accordion-container h2 {
    color: white;
}

.description {
    text-align: center;
    font-size: 1.1em;
    margin-bottom: 40px;
    color: #555;
}

.accordion-container.dark-theme .description {
    color: #ccc;
}

.accordion-item {
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-bottom: 12px;
    background-color: #fff;
    transition: all 0.3s ease;
}

.dark-theme .accordion-item {
    background-color: #2a2a2a;
    border-color: #444;
}

.accordion-header {
    cursor: pointer;
    padding: 16px 20px;
    font-size: 1.1em;
    font-weight: bold;
    display: flex;
    align-items: center;
    background-color: #235620;
    color: #fff;
    transition: background-color 0.3s;
}

.accordion-header i {
    margin-right: 12px;
}

.accordion-header span {
    margin-left: auto;
    font-size: 1em;
}

.accordion-header.open {
    background-color: #235620;
}

.accordion-body {
    padding: 20px;
    background-color: #f1f1f1;
    color: #235620;
    display: none;
}

.dark-theme .accordion-body {
    background-color: #3a3a3a;
    color: #eee;
}

.accordion-body.show {
    display: block;
}

@media (max-width: 600px) {
    .accordion-container h2 {
        font-size: 2em;
    }

    .accordion-header {
        font-size: 1em;
    }
}
</style>
