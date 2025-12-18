import { createRouter, createWebHistory } from "vue-router";
import LandingPage from "./views/LandingPage.vue";
import Contact from "./views/Contact.vue";
import Resources from "./views/Resources.vue";
import Blogs from "./views/Blogs.vue";
import OurTeam from "./views/OurTeam.vue";
import OurGallery from "./views/OurGallery.vue";
import About from "./views/About.vue";
import Donate from "./views/Donate.vue";
import NotFound from "./views/NotFound.vue";

const routes = [
    { path: "/", name: "Home", component: LandingPage },
    { path: "/resources", name: "Resources", component: Resources },
    { path: "/blogs", name: "Blogs", component: Blogs },
    { path: "/our-gallery", name: "OurGallery", component: OurGallery },
    { path: "/our-team", name: "OurTeam", component: OurTeam },
    { path: "/contact-us", name: "Contact", component: Contact },
    { path: "/About-us", name: "About", component: About },
    { path: "/donate", name: "Donate", component: Donate },

    {
        path: "/:pathMatch(.*)*",
        name: "NotFound",
        component: NotFound,
        meta: { hideLayout: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
