<template>
    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">
                        Trained Painters List
                    </h2>
                    <small class="text-sm text-gray-500"
                        >People we have trained across the country</small
                    >
                </div>
            
                <div class="flex flex-col ">
                    <div class="flex flex-row justify-between py-4">
                        <div class="flex flex-row">
                            <input type="text"
                                class="bg-gray-200 w-72 appearance-none border-2 border-gray-200 rounded text-xs px-5 mr-1 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500"
                                v-model="search" @keyup.enter="trainedCustomers" placeholder="Search Trained Painters" />
                        </div>
                        <div class="mr-2 mt-1">
                            <router-link :to="{ name: 'customers' }" class="border-solid border-1 border-sky-500 text-sm bg-sky-500 text-white rounded-md px-4 py-2">
                                View Customers
                            </router-link>
                        </div>
                    </div>
                </div>
               
            </div>

            <!-- Table -->
            <div class="bg-white shadow-lg">
                <div class="">
                    <div class="overflow-x-auto">
                        <BaseTable :columns="columns">
                            <tr
                                v-for="customer in customers"
                                :key="customer.id"
                            >
                                <td class="p-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="font-medium ml-3 text-gray-800"
                                        >
                                            {{ customer.name }}
                                        </div>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">
                                        {{ customer.phone }}
                                    </div>
                                </td>

                                <td class="p-2 whitespace-nowrap">
                                    <div
                                        class="text-left capitalize font-medium"
                                    >
                                        {{ customer.district }}
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div
                                        class="text-left capitalize font-medium"
                                    >
                                        {{ customer.dealer }}
                                    </div>
                                </td>
                               
                                <td class="p-2 whitespace-nowrap">
                                    <div
                                        class="text-left capitalize font-medium"
                                    >
                                        {{
                                            changeDateFormat(
                                                customer.created_at
                                            )
                                        }}
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div
                                        class="text-left capitalize font-medium"
                                    >
                                        
                                        <button
                                            v-if="customer.status == 'pending'"
                                            @click="
                                                deleteTrained(
                                                    customer.id,
                                                    this.currentPage
                                                )
                                            "
                                            class="text-xs text-red-500 py-1 px-4"
                                        >
                                        
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </BaseTable>
                    </div>
                </div>
            </div>

            <div class="flex justify-center my-5">
                <ThePaginator
                    :links="links"
                    :currentPage="currentPage"
                    :lastPage="lastPage"
                    @pagechanged="showMore"
                />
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
                { name: "District", key: "district", sortable: true },
                { name: "Dealer", key: "dealer", sortable: true },
                { name: "Date", key: "dealer", sortable: true },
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
        };
    },
    created() {
        this.getTrainedPainters();
    },
   
    methods: {
        async getTrainedPainters(page = 1) {
            if(this.search !='')
                var query = 'api/trained' + '?page=' + page + '&search=' + this.search;
            else
                var query = 'api/trained' + '?page=' + page;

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
            this.getTrainedPainters(page);
        },
        
        deleteTrained: async function (id, page) {
            const headers = {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            };

            const response = await axios
                .get("/api/customer/delete/" + id, { headers })
                .then((response) => {
                    this.getTrainedPainters(page);
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },
        trainedCustomers: async function() {
            this.getTrainedPainters();
        },
    },
};
</script>

<style></style>
