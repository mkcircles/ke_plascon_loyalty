<template>
    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">
                        Payment Requests
                    </h2>
                    <small class="text-sm text-gray-500"
                        >Payments processed for customers</small
                    >
                </div>
                <div class="flex flex-col">
                    <button
                        class="bg-blue-500 hover:bg-blue-700 text-xs uppercase text-white font-bold py-1 px-4 mt-3 rounded"
                    >
                        Export Report
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-lg">
                <div class="overflow-x-auto">
                    <BaseTable :columns="columns">
                        <tr v-for="payment in payments" :key="payment.id">
                            <td class="p-2 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="font-medium ml-3 text-gray-800">
                                        {{ payment.customer.name }}
                                    </div>
                                </div>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left">{{ payment.phone }}</div>
                            </td>

                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left">{{ payment.amount }} <span class="text-gray-500 text-xs">Ugx</span></div>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left">{{ payment.description }}</div>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <span :title="payment.provider_reason" :class="fieldState(message.status)">{{ payment.status }}</span>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left capitalize font-medium">
                                    {{ changeDateFormat(payment.updated_at) }}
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
    </section>
</template>

<script>
import axios from "axios";
import { ref, onMounted } from "vue";
import moment from "moment";
import BaseTable from "@/UI/BaseTable.vue";
import ThePaginator from "@/UI/ThePaginator.vue";

let payments = ref("");
export default {
    components: {
        BaseTable,
        ThePaginator,
    },
    data() {
        return {
            columns: [
                { name: "Customer", key: "customer", sortable: true },
                { name: "Phone Number", key: "phone", sortable: true },
                { name: "Amount", key: "amount", sortable: true },
                { name: "Description", key: "description", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Created At", key: "date", sortable: true },
            ],
            payments: payments,
            isModalOpen: false,
            message: "",
            errors: "",
            links: [],
            currentPage: 1,
            lastPage: 1,
            products: [],
        };
    },
    created() {
        this.getPayments();
    },
    methods: {
        async getPayments(page = 1) {
            console.log(page);
            const response = await axios.get(
                `/api/payments?page=${page}`,
                {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem(
                            "token"
                        )}`,
                    },
                }
            );
            console.log(response.data.data.data);

            this.payments = response.data.data.data;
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
            this.getInMessages(page);
        },
        fieldState(status) {
            if (status == "pending" || status == "Pending") {
                return "bg-orange-200 text-orange-800 capitalize py-1 px-3 rounded-full text-xs";
            } else if (status === "valid" || status === "Valid") {
                return "bg-green-200 text-green-600 capitalize py-1 px-3 rounded-full text-xs";
            } else {
                return "bg-red-200 text-red-800 capitalize py-1 px-3 rounded-full text-xs";
            }
        },
    },
};
</script>

<style></style>
