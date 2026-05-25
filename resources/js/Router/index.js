import { createRouter, createWebHistory } from "vue-router";

import AuthLayout from "@/Layout/AuthLayout.vue";
import MasterLayout from "@/Layout/MasterLayout.vue";

import Login from "@/Auth/Login.vue";
import Dashboard from "@/Pages/Dashboard.vue";
import Admins from "@/Pages/Admins.vue";
import Products from "@/Pages/Products.vue";
import Codes from "@/Pages/Codes.vue";
import Customers from "@/Pages/Customers.vue";
import InMessages from "@/Pages/InMessages.vue";
import OutMessages from "@/Pages/OutMessages.vue";
import Customer from "@/Pages/Customer.vue";
import Trained from "@/Pages/Trained.vue";
import Payments from "@/Pages/Payments.vue";
import Dealers from "@/Pages/Dealers.vue";
import Dealer from "@/Pages/Dealer.vue";
import Sales from "@/Pages/Sales.vue";
import Events from "@/Pages/Events.vue";
import EventDetails from "@/Pages/EventDetails.vue";


const routes = [
    {
        path: '/',
        redirect: '/login',
        component: AuthLayout,
        meta: { isGuest: true },
        children: [
            { path: '/', name: "home", component: Login },
            { path: '/login', name: "login", component: Login },
        ]
    },
    {
        path: '/dashboard',
        redirect: '/dashboard',
        component: MasterLayout,
        meta: { isAuth: true },
        children: [
            { path: "/dashboard", name: "dashboard", component: Dashboard },
            { path: "/users", name: "users", component: Admins },
            { path: "/trained-painters", name: "painters", component: Trained },
            { path: "/products", name: "products", component: Products },
            { path: "/codes", name: "codes", component: Codes },
            { path: "/customers", name: "customers", component: Customers },
            { path: "/messages/incoming", name: "incoming", component: InMessages },
            { path: "/messages/sent", name: "outgoing", component: OutMessages },
            { path: "/customer/:id", name: "customer", component: Customer },
            { path: "/payments", name: "payments", component: Payments },
            { path: "/dealers", name: "dealers", component: Dealers },
            { path: "/dealer/:id", name: "dealer", component: Dealer },
            { path: "/sales", name: "sales", component: Sales },
            { path: "/events", name: "events", component: Events },
            { path: "/events/:id", name: "event-details", component: EventDetails },

        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    if (to.meta.isAuth && !localStorage.getItem('token')) {
        next({ name: 'login' });
    } else if (to.meta.isGuest && localStorage.getItem('token')) {
        next({ name: 'dashboard' });
    } else {
        next();
    }
});

export default router;
