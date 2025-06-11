<script>
import { ref, onMounted } from "vue";

export default {
    name: "FAQSection",
    props: {
        isDarkMode: {
            type: Boolean,
            default: false,
        },
    },
    setup(props) {
        const sectionVisible = ref(false);

        const openAccordionItem = ref(null);

        const toggleAccordion = (itemId) => {
            if (openAccordionItem.value === itemId) {
                openAccordionItem.value = null;
            } else {
                openAccordionItem.value = itemId;
            }
        };

        onMounted(() => {
            const section = document.querySelector(".faq-wrapper");
            if (section) {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                sectionVisible.value = true;
                                observer.unobserve(section);
                            }
                        });
                    },
                    { threshold: 0.1 }
                );
                observer.observe(section);
            }
        });

        return {
            sectionVisible,
            openAccordionItem,
            toggleAccordion,
        };
    },
};
</script>

<template>
    <section
        class="faq-wrapper"
        :class="{
            'dark-theme-faq-wrapper': isDarkMode,
            'animate-fade-in-up': sectionVisible,
        }"
    >
        <div
            class="faq-image"
            :class="{ 'animate-slide-left': sectionVisible }"
        >
            <img src="/public/assets/images/faq.jpg" alt="FAQ Illustration" />
        </div>

        <div
            class="faq-content"
            :class="{
                'dark-theme-faq-content': isDarkMode,
                'animate-slide-right': sectionVisible,
            }"
        >
            <h2
                class="faq-title"
                :class="{ 'dark-theme-faq-title': isDarkMode }"
            >
                Frequently Asked Questions
            </h2>
            <div class="accordion" id="faqAccordion">
                <div
                    class="accordion-item"
                    :class="{ 'dark-theme-accordion-item': isDarkMode }"
                >
                    <h2 class="accordion-header" id="faq-header-1">
                        <button
                            class="accordion-button"
                            :class="{
                                'dark-theme-accordion-button': isDarkMode,
                                collapsed: openAccordionItem !== 'faqContent1',
                                'not-collapsed':
                                    openAccordionItem === 'faqContent1',
                            }"
                            type="button"
                            @click="toggleAccordion('faqContent1')"
                            :aria-expanded="
                                openAccordionItem === 'faqContent1'
                                    ? 'true'
                                    : 'false'
                            "
                            aria-controls="faqContent1"
                        >
                            Who We Are?
                        </button>
                    </h2>
                    <div
                        id="faqContent1"
                        class="accordion-collapse"
                        :class="{ show: openAccordionItem === 'faqContent1' }"
                        aria-labelledby="faq-header-1"
                    >
                        <div
                            class="accordion-body"
                            :class="{ 'dark-theme-accordion-body': isDarkMode }"
                        >
                            We are a grassroots, youth-led nonprofit
                            organization based in Karamoja, Uganda. We promote
                            agroecology, biodiversity and environmental
                            conservation to foster sustainable rural development
                            and enhance food security.
                        </div>
                    </div>
                </div>

                <div
                    class="accordion-item"
                    :class="{ 'dark-theme-accordion-item': isDarkMode }"
                >
                    <h2 class="accordion-header" id="faq-header-2">
                        <button
                            class="accordion-button"
                            :class="{
                                'dark-theme-accordion-button': isDarkMode,
                                collapsed: openAccordionItem !== 'faqContent2',
                                'not-collapsed':
                                    openAccordionItem === 'faqContent2',
                            }"
                            type="button"
                            @click="toggleAccordion('faqContent2')"
                            :aria-expanded="
                                openAccordionItem === 'faqContent2'
                                    ? 'true'
                                    : 'false'
                            "
                            aria-controls="faqContent2"
                        >
                            Our Area of Focus?
                        </button>
                    </h2>
                    <div
                        id="faqContent2"
                        class="accordion-collapse"
                        :class="{ show: openAccordionItem === 'faqContent2' }"
                        aria-labelledby="faq-header-2"
                    >
                        <div
                            class="accordion-body"
                            :class="{ 'dark-theme-accordion-body': isDarkMode }"
                        >
                            Agroecological Farming -Promoting ecologically
                            sustainable agriculture. Biodiversity Conservation -
                            Protecting native seeds, species, and ecosystems.
                            Environmental Education -Raising awareness about
                            ecological balance. Youth Empowerment -Training
                            rural young farmers and environmental leaders.
                            Community Resilience -Addressing climate adaptation,
                            food sovereignty, and livelihoods.
                        </div>
                    </div>
                </div>

                <div
                    class="accordion-item"
                    :class="{ 'dark-theme-accordion-item': isDarkMode }"
                >
                    <h2 class="accordion-header" id="faq-header-3">
                        <button
                            class="accordion-button"
                            :class="{
                                'dark-theme-accordion-button': isDarkMode,
                                collapsed: openAccordionItem !== 'faqContent3',
                                'not-collapsed':
                                    openAccordionItem === 'faqContent3',
                            }"
                            type="button"
                            @click="toggleAccordion('faqContent3')"
                            :aria-expanded="
                                openAccordionItem === 'faqContent3'
                                    ? 'true'
                                    : 'false'
                            "
                            aria-controls="faqContent3"
                        >
                            How We Work?
                        </button>
                    </h2>
                    <div
                        id="faqContent3"
                        class="accordion-collapse"
                        :class="{ show: openAccordionItem === 'faqContent3' }"
                        aria-labelledby="faq-header-3"
                    >
                        <div
                            class="accordion-body"
                            :class="{ 'dark-theme-accordion-body': isDarkMode }"
                        >
                            Our community-driven model focuses on participatory
                            learning, farmer-to-farmer extension, and
                            partnerships with local and international
                            institutions to promote ownership and
                            sustainability. We use the Resilience Design
                            Regenerative Agriculture approach to improve soil
                            water holding capacity, stabilize hydrology, build
                            indigenous biodiversity and transform rural food
                            systems in a coherent manner.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.faq-wrapper {
    max-width: 1200px;
    margin: auto;
    padding: 60px 15px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 30px;
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.faq-wrapper.animate-fade-in-up {
    opacity: 1;
    transform: translateY(0);
}

.faq-image {
    flex: 1;
    min-width: 300px;
    text-align: center;
    opacity: 0;
    transform: translateX(-50px);
    transition: opacity 0.8s ease-out 0.2s, transform 0.8s ease-out 0.2s;
}

.faq-image.animate-slide-left {
    opacity: 1;
    transform: translateX(0);
}

.faq-image img {
    max-width: 100%;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.faq-content {
    flex: 1;
    min-width: 300px;
    background: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    opacity: 0;
    transform: translateX(50px);
    transition: opacity 0.8s ease-out 0.4s, transform 0.8s ease-out 0.4s;
}

body.dark-theme-body .faq-content {
    background-color: #253328;
}

.faq-content.animate-slide-right {
    opacity: 1;
    transform: translateX(0);
}

.faq-title {
    font-size: 30px;
    font-weight: bold;
    color: #235620;
    margin-bottom: 20px;
}

body.dark-theme-body .faq-title {
    color: white;
}

.accordion-button {
    background-color: #f1f1f1;
    font-weight: 600;
    transition: background-color 0.3s ease, color 0.3s ease;
    border-radius: 10px;
    padding: 15px 20px;
    width: 100%;
    text-align: left;
    border: none;
    position: relative;
    cursor: pointer;
}

body.dark-theme-body .accordion-button {
    background-color: #235620;
    color: white;
}

.accordion-button:not(.collapsed) {
    background-color: #e8f0fe;
    color: #235620;
    box-shadow: none;
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(4, 241, 111, 0.25);
    outline: none;
}

.accordion-button:hover {
    background-color: #e0e0e0;
}

.accordion-button::after {
    content: "\25BC";
    font-size: 0.8em;
    position: absolute;
    right: 20px;
    transition: transform 0.3s ease-in-out;
}

.accordion-button.not-collapsed::after {
    transform: rotate(180deg);
}

.accordion-body {
    background: #ffffff;
    font-size: 1rem;
    padding: 0 20px;
    border-top: 1px solid #dee2e6;
    overflow: hidden;
    max-height: 0;
    transition: max-height 0.3s ease-out, padding 0.3s ease-out;
}

.accordion-collapse.show .accordion-body {
    max-height: 200px;
    padding: 15px 20px;
}

.accordion-item {
    border: none;
    margin-bottom: 10px;
    border-radius: 10px;
    overflow: hidden;
}

@media (max-width: 768px) {
    .faq-wrapper {
        flex-direction: column;
        text-align: center;
        padding: 30px 15px;
    }

    .faq-image,
    .faq-content {
        transform: none;
        transition: opacity 0.8s ease-out;
    }

    .faq-image.animate-slide-left,
    .faq-content.animate-slide-right {
        transform: none;
    }

    .faq-content {
        text-align: left;
    }
}
</style>
