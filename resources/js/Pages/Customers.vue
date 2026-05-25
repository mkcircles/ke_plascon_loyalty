<template>
    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">
                        Registered Painters
                    </h2>
                    <small class="text-sm text-gray-500">Painters that have interacted with the Painters
                        Program</small>
                </div>

                <div class="flex flex-col ">
                    <div class="flex flex-row justify-between py-4">

                        <div class="flex flex-row">
                            <input type="text"
                                class="bg-gray-200 w-72 appearance-none border-2 border-gray-200 rounded text-xs px-4 mr-1 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500"
                                v-model="search" @keyup.enter="searchCustomers"
                                placeholder="Search Painters by name or location" />
                        </div>
                        <div class="mr-2 mt-1">
                            <!-- <router-link :to="{ name: 'painters' }" class="border-solid border-1 border-sky-500 text-sm bg-sky-500 text-white rounded-md px-4 py-2">
                                View Trained Painters
                            </router-link> -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-lg">
                <div class="">
                    <div class="overflow-x-auto">
                        <BaseTable :columns="columns">
                            <tr v-for="customer in customers" :key="customer.id">
                                <td class="p-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="font-medium ml-3 mr-2 capitalize text-gray-800">
                                            {{ customer.name }}
                                        </div>
                                        <span v-if="customer.is_trained"
                                            :class="isTrained(customer.is_trained)">Trained</span>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">
                                        {{ customer.msisdn }}
                                    </div>
                                </td>

                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium">
                                        {{ customer.location }}
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium">
                                        {{ customer.district }}
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left  text-gray-500">
                                        <span class="capitalize font-medium text-green-500">
                                            {{ formatNumber(customer.wallet.wallet_balance) }}
                                        </span> Ugx
                                    </div>
                                </td>
                                <!-- <td class="p-2 whitespace-nowrap">
                                    <div class="text-left text-gray-500">
                                        <span class="capitalize font-medium text-green-500">
                                            {{ formatNumber(customer.wallet.accessible_balance) }}
                                        </span>
                                            Buckets
                                    </div>
                                </td> -->
                                <td class="p-2 whitespace-nowrap">
                                    <span :class="fieldState(customer.status)">{{ customer.status }}</span>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium">
                                        {{
                                            changeDateFormat(
                                                customer.created_at
                                            )
                                        }}
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium">
                                        <router-link :to="{ name: 'customer', params: { id: customer.id } }"
                                            class="text-xs text-blue-500 font-bold px-2 ml-4">
                                            View
                                        </router-link>
                                        <span v-if="isAdmin">

                                            <button v-if="customer.status == 'pending'" @click="
                                                updateCustomerStatus(
                                                    customer.id,
                                                    'approved',
                                                    this.currentPage
                                                )
                                                " class="text-xs text-green-500 py-1 px-4 rounded">
                                                Approve
                                            </button>
                                            <button v-if="customer.status == 'approved'" @click="
                                                updateCustomerStatus(
                                                    customer.id,
                                                    'suspended',
                                                    this.currentPage
                                                )
                                                " class="text-xs text-red-500 py-1 px-4 rounded">
                                                Suspend
                                            </button>

                                            <button v-if="
                                                customer.status == 'suspended'
                                            " @click="
                                                updateCustomerStatus(
                                                    customer.id,
                                                    'approved',
                                                    this.currentPage
                                                )
                                                " class="text-xs text-green-500 py-1 px-4 rounded">
                                                Activate
                                            </button>
                                            <button v-if="customer.status == 'pending'" @click="
                                                deleteCustomer(
                                                    customer.id,
                                                    this.currentPage
                                                )
                                                " class="text-xs text-red-500 py-1 px-4">

                                                Delete
                                            </button>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </BaseTable>
                    </div>
                </div>
            </div>

            <div class="flex justify-center my-5">
                <ThePaginator :links="links" :currentPage="currentPage" :lastPage="lastPage" @pagechanged="showMore" />
            </div>
        </div>
    </section>
</template>

<script>
import axios from "axios";
import { ref, onMounted } from "vue";
import moment from "moment";
import BaseTable from "@/UI/BaseTable.vue";
import ThePaginator from "@/UI/ThePaginator.vue";
import { toNumber } from "@vue/shared";

let customers = ref("");
let search = ref("");
export default {
    components: {
        BaseTable,
        ThePaginator,
    },
    data() {
        return {
            columns: [
                { name: "Name", key: "name", sortable: true },
                { name: "Phone Number", key: "product", sortable: true },
                { name: "Location", key: "location", sortable: true },
                { name: "District", key: "district", sortable: true },
                { name: "Wallet Balance", key: "balance", sortable: true },
                // { name: "Allocated products", key: "accessible", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Created At", key: "date", sortable: true },
                { name: "Action", key: "action", sortable: true },
            ],
            customers: customers,
            isModalOpen: false,
            message: "",
            errors: "",
            links: [],
            currentPage: 1,
            lastPage: 1,
            products: [],
            search: search,
            isAdmin: false
        };
    },
    created() {
        this.getCustomers();
        this.isAdmin = localStorage.getItem("roles") === "admin";

    },
    watch: {
        search: function (newSearch) {
            this.searchCustomers();
        },
    },

    methods: {
        toNumber,
        async getCustomers(page = 1) {
            if (this.search != '')
                var query = 'api/customers' + '?page=' + page + '&search=' + this.search;
            else
                var query = 'api/customers' + '?page=' + page;

            const response = await axios.get(query, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });

            this.customers = response.data.data.data;
            this.links = response.data.data.links;
            this.currentPage = response.data.data.current_page;
            this.lastPage = response.data.data.last_page;
        },
        showModal() {
            this.isModalOpen = true;
        },
        formatNumber(number) {
            return number.toLocaleString(); z`∂zxr313r31`
        },
        closeModal() {
            this.isModalOpen = false;
        },
        changeDateFormat(date) {
            if (date == null) {
                return "";
            }
            return moment(date).format("DD/MM/YYYY");
        },
        showMore(page) {
            this.getCustomers(page);
        },
        fieldState(status) {
            if (status === "pending") {
                return "bg-gray-100 text-gray-700 capitalize py-1 px-3 rounded-full text-xs";
            } else if (status === "approved") {
                return "bg-green-200 text-green-600 capitalize py-1 px-3 rounded-full text-xs";
            } else {
                return "bg-red-200 text-red-600 capitalize py-1 px-3 rounded-full text-xs";
            }
        },
        updateCustomerStatus: async function (id, status, page) {
            const headers = {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            };
            let params = {
                id: id,
                status: status,
            };
            const response = await axios
                .get("/api/customer/update/status/" + id + "/" + status, {
                    headers,
                })
                .then((response) => {
                    this.getCustomers(page);
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },
        deleteCustomer: async function (id, page) {
            const headers = {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            };

            const response = await axios
                .get("/api/customer/delete/" + id, { headers })
                .then((response) => {
                    this.getCustomers(page);
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },
        searchCustomers: async function () {
            this.getCustomers();
        },
        //Check if customer is_trained parameter isn't null
        isTrained: function (is_trained) {
            if (is_trained == null) {
                return "bg-red-100 text-red-800 text-xs font-medium px-2 py-0.5 rounded dark:bg-red-900 dark:text-red-300";
            } else {
                return "bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded dark:bg-green-900 dark:text-green-300";
            }
        },


    },
};
</script>

<style></style>
