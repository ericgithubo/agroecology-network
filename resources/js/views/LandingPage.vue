<script>
import Landing from "../Components/Landing.vue";
import AreaOfFocus from "../Components/AreaOfFocus.vue";

import Mission from "../Components/Mission.vue";

import Faq from "../Components/Faq.vue";
import Core from "../Components/Core.vue";
import Partner from "./Partner.vue";

export default {
    components: {
        Landing,
     AreaOfFocus,
        Mission,
       
        Faq,
        Core,
        Partner,
    },
};
</script>

<template>
    <div>
        <Landing />
      
        <Mission />
        <AreaOfFocus/>
        <Faq />
        <Core />
        <Partner/>
    </div>
</template>
