import { createRouter, createWebHistory } from "vue-router";
import LandingPage from "./views/LandingPage.vue";
import Ok from "./views/Ok.vue";
import Gallery from "./views/Gallery.vue";
import OurTeam from "./views/OurTeam.vue";
import Blogs from "./views/Blogs.vue";
import Resources from "./views/Resources.vue";

import About from "./views/About.vue";


import NotFound from "./views/NotFound.vue";


const routes = [
 { path: "/", name: "Home", component: LandingPage },
 { path: "/gallery" ,name:"Gallery", component: Gallery},
 { path: "/team", name:"OurTeam", component: OurTeam},
{ path: "/blogs", name: "Blogs", component: Blogs },
 { path: "/resources", name:"Resources", component: Resources},
  { path: "/ok", name: "Ok", component: Ok },
 { path: "/About-us" ,name: "About", component: About},


  {
  path: "/:pathMatch(.*)*",
  name: "NotFound",
  component: NotFound,
  meta: { hideLayout: true }
}

];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
