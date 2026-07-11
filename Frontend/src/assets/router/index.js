import { createRouter, createWebHistory } from "vue-router";

// Following your file tree: src/pages/Home.vue Home from ""../pages/Home.vue";
import Home from "../../pages/Home.vue";

// Following your file tree: src/layouts/...
// Corrected imports to look inside the 'src' folder
import PublicLayout from "../layouts/PublicLayout.vue"; 
import Admin1Layout from "../layouts/Admin1Layout.vue";
import Admin2Layout from "../layouts/Admin2Layout.vue";
import UserLayout from "../layouts/UserLayout.vue";
// Following your file tree: src/pages/Auth/Login.vue (Based on your screenshot)
import Login from "../../pages/Auth/Login.vue";

// Following your file tree: src/pages/Admin1/Dashboard.vue (Based on your screenshot)
import Admin1Dashboard from "../../pages/Admin1/Dashboard.vue";

const routes = [
    {
        path: "/home",
        name: "home",
        component: Home
    },
    {
        path: "/",
        component: PublicLayout,
        children: [
            {
                path: "",
                name: "login",
                component: Login
            }
        ]
    },
    {
        path: "/admin1",
        component: Admin1Layout,
        children: [
            {
                path: "dashboard",
                component: Admin1Dashboard
            }
        ]
    }
];

export default createRouter({
    history: createWebHistory(),
    routes
});