<script setup>
// No script logic needed
</script>

<template>
    <section class="where-we-work-section" data-aos="fade-up">
        <div class="container">
            <div class="section-header" data-aos="zoom-in">
                <h2 style="font-size: 30px;">Where We Work</h2>
            </div>

            <div class="content-grid">
                <div
                    class="text-box"
                    data-aos="fade-right"
                    data-aos-delay="100"
                >
                    <h3>Current Focus Area</h3>
                    <p>
                        At the moment, we are working in
                        <span class="highlight">Abim District</span>, and we
                        hope to extend our work across the other remaining rural
                        communities of <span class="highlight">Karamoja</span> –
                        one of Uganda’s most marginalized and climate-vulnerable
                        regions.
                    </p>
                </div>

                <div class="text-box" data-aos="fade-left" data-aos-delay="200">
                    <h3>Why Karamoja?</h3>
                    <p>
                        Karamoja faces significant climate challenges. Our
                        mission is to support these communities through
                        participatory learning, regenerative practices, and
                        sustainable development that builds long-term
                        resilience.
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.where-we-work-section {
    background-color: #f0fdf4;
    padding: 4rem 1.5rem;
    transition: background-color 0.3s ease, color 0.3s ease;
}

body.dark-theme-body .where-we-work-section {
    background-color: #121212;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.section-header h2 {
    text-align: center;
    margin-bottom: 2rem;
    font-size: 2.5rem;
    font-weight: bold;
    color: #235620;
    transition: color 0.3s ease;
}

body.dark-theme-body .section-header h2 {
    color: white;
}

.content-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
}

.text-box {
    background-color: #ffffff;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease,
        background-color 0.3s ease;
}

.text-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

body.dark-theme-body .text-box {
    background-color: #222;
    color: white;
    border: 1px solid #2e7d32;
}

.text-box h3 {
    font-size: 1.5rem;
    color: #235620;
    font-weight: bold;
    margin-bottom: 1rem;
}

body.dark-theme-body .text-box h3 {
    color: #90ee90;
}

.text-box p {
    font-size: 1rem;
    color: #374151;
    line-height: 1.7;
}

body.dark-theme-body .text-box p {
    color: #ddd;
}

.highlight {
    color: #15803d;
    font-weight: 600;
}

@media (min-width: 768px) {
    .content-grid {
        grid-template-columns: 1fr 1fr;
    }

    .section-header h2 {
        font-size: 3rem;
    }
}
</style>
