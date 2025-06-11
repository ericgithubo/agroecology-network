<script>
import Landing from "../Components/Landing.vue";
import About from "../Components/About.vue";
import Mission from "../Components/Mission.vue";
import Services from "../Components/Services.vue";
import Faq from "../Components/Faq.vue";
import Core from "../Components/Core.vue";
import Partner from "./Partner.vue";

export default {
    components: {
        Landing,
        About,
        Mission,
        Services,
        Faq,
        Core,
        Partner,
    },
};
</script>

<template>
    <div>
        <Landing />
        <About />
        <Mission />
        <Services />
        <Faq />
        <Core />
        <Partner/>
    </div>
</template>
