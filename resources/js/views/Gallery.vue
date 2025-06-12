<template>
    <div class="under-construction" :class="{ 'dark-theme': isDarkMode }">
        <h1 class="title">Resources / Library Page Under Development....</h1>
        <p class="subtitle">
            We're working hard to bring you new content. Stay tuned!
        </p>
    </div>
</template>

<script>
export default {
    name: "UnderConstruction",
    props: {
        isDarkMode: {
            type: Boolean,
            default: false,
        },
    },
};
</script>

<style scoped>
.under-construction {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 70vh;
    padding: 2rem;
    background: linear-gradient(to right, #f9f9f9, #eaf1f8);
    color: #235620;
    text-align: center;
    animation: fadeIn 1.5s ease-in-out;
}

body.dark-theme-body .under-construction {
    background: linear-gradient(to right, #222, #222);
    color: white;
}

.title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.subtitle {
    font-size: 1.25rem;
    max-width: 600px;
}

@media (max-width: 768px) {
    .title {
        font-size: 2rem;
    }
    .subtitle {
        font-size: 1rem;
    }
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
