import { createRouter, createWebHistory } from "vue-router";
import AnimalList from "./pages/AnimalList.vue";
import AnimalDetail from "./pages/AnimalDetail.vue";
import NotFound from "./pages/NotFound.vue";

export default createRouter({
    history: createWebHistory("/app/"),
    routes: [
        { path: "/", name: "animaux", component: AnimalList },
        { path: "/animaux/:id", name: "animal", component: AnimalDetail },
        { path: "/:pathMatch(.*)*", component: NotFound },
    ],
});
