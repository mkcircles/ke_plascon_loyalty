<template>
    <section class="">
        <div class="flex flex-row space-x-4 mb-8">
            <div class="basis-2/5 gap-6 -ml-4 pt-4 p-2">
                <h3 class="text-lg mb-1 uppercase text-red-400 font-semibold">{{ customer.name }}</h3>
                <p class="-mt-1 text-gray-500 font-sans leading-normal text-xs">
                    <strong>Phone number</strong>: {{ customer.msisdn }}
                </p>
                <p class="-mt-1 text-gray-500 font-sans leading-normal text-xs">
                    <strong>Group</strong>: {{ customer.group }}
                </p>


            </div>
            <div class="basis-1/5 gap-6 bg-blue-100 rounded p-4">
                <div class="flex flex-row -mx-3">
                    <div class="flex-none w-2/3 max-w-full px-3">
                        <div>
                            <p class="mb-0 font-sans font-semibold leading-normal text-sm">
                                Points Gathered
                            </p>
                            <p class="mb-0 ">
                                {{ customer.wallet.wallet_balance }} <small>ugx</small>
                            </p>
                        </div>
                    </div>
                    <div class="px-3 text-right basis-1/3"></div>
                </div>
            </div>
            <div class="basis-1/5 gap-6 bg-red-100 rounded p-4">
                <div class="flex flex-row -mx-3">
                    <div class="flex-none w-2/3 max-w-full px-3">
                        <div>
                            <p class="mb-0 font-sans font-semibold leading-normal text-sm">
                                Location
                            </p>
                            <p class="mb-0 text-sm capitalize">
                                {{
                                    customer.location + ", " + customer.district
                                }}
                            </p>

                        </div>
                    </div>
                    <div class="px-3 text-right basis-1/3"></div>
                </div>
            </div>
            <div class="basis-1/5 gap-6 bg-gray-100 rounded p-4">
                <div class="flex flex-row -mx-3">
                    <div class="flex-none w-2/3 max-w-full px-3">
                        <div class="justify-between">
                            <p class="mb-0 font-sans font-semibold leading-normal text-sm">
                                Messages Received
                            </p>
                            <p class="mb-0 text-sm">
                                {{ total }}
                                <span class="text-xs text-lime-500 float-right ">{{ Valid }} Valid</span>
                            </p>
                        </div>
                    </div>
                    <div class="px-3 text-right basis-1/3"></div>
                </div>
            </div>
        </div>
    </section>
    <section class="">
        <div class="flex flex-col">

            <div class="flex border-b border-gray-200 mb-6">
                <button @click="setActiveTab('messages')" :class="[
                    'py-2 px-4 text-sm font-medium border-b-2 transition-colors duration-200',
                    activeTab === 'messages'
                        ? 'border-indigo-500 text-indigo-600'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-200'
                ]">
                    Messages
                </button>
                <button @click="setActiveTab('transactions')" :class="[
                    'py-2 px-4 text-sm font-medium border-b-2 transition-colors duration-200',
                    activeTab === 'transactions'
                        ? 'border-indigo-500 text-indigo-600'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-200'
                ]">
                    Transactions
                </button>
            </div>
            <!-- Table -->
            <div v-if="activeTab === 'messages'" class="bg-white">
                <div class="flex flex-row justify-between py-4">
                    <div class="flex flex-col">
                        <h2 class="font-semibold text-sm uppercase text-gray-700">
                            Incoming Messages
                        </h2>
                        <small class="text-sm text-gray-400 -mt-1">Messages received from from
                            {{ customer.msisdn }}</small>
                    </div>
                    <div class="flex flex-col"></div>
                </div>
                <div class="overflow-x-auto">
                    <BaseTable :columns="messageColumns">
                        <tr v-for="message in messages" :key="message.id">
                            <td class="p-2 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="font-medium ml-3 uppercase text-gray-800">
                                        {{ message.message }}
                                    </div>
                                </div>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left">{{ message.from }}</div>
                            </td>

                            <td class="p-2 whitespace-nowrap">
                                <span :class="fieldState(message.status)">{{
                                    message.status
                                }}</span>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left capitalize font-medium">
                                    {{ changeDateFormat(message.created_at) }}
                                </div>
                            </td>
                        </tr>
                    </BaseTable>

                    <div class="flex justify-center my-5">
                        <ThePaginator :links="links" :currentPage="currentPage" :lastPage="lastPage"
                            @pagechanged="showMore" />
                    </div>
                </div>

            </div>
            <div v-if="activeTab === 'transactions'" class="bg-white">
                <div class="flex flex-row justify-between py-4">
                    <div class="flex flex-col">
                        <h2 class="font-semibold text-sm uppercase text-gray-700">
                            Payments
                        </h2>
                        <small class="text-sm text-gray-400 -mt-1">Payments made to {{ customer.name }} from
                            {{ customer.msisdn }}</small>
                    </div>
                    <div class="flex flex-col"></div>
                </div>
                <div class="overflow-x-auto">
                    <BaseTable :columns="transactionColumns">
                        <tr v-for="transaction in transactions" :key="transaction.id">
                            <td class="p-2 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="font-medium ml-3 text-gray-800">
                                        {{ transaction.message }}
                                    </div>
                                </div>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left">{{ transaction.from }}</div>
                            </td>

                            <td class="p-2 whitespace-nowrap">
                                <span :class="fieldState(transaction.status)">{{
                                    transaction.status
                                }}</span>
                            </td>
                            <td class="p-2 whitespace-nowrap">
                                <div class="text-left capitalize font-medium">
                                    {{ changeDateFormat(transaction.created_at) }}
                                </div>
                            </td>
                        </tr>
                    </BaseTable>

                </div>
                <div class="flex justify-center my-5">
                    <ThePaginator :links="links" :currentPage="pagination.currentPage" :lastPage="pagination.lastPage"
                        @pagechanged="showMore" />
                </div>
            </div>
        </div>


    </section>


</template>

<script>
import axios from "axios";
import { ref, onMounted, computed } from "vue";
import moment from "moment";
import BaseTable from "@/UI/BaseTable.vue";
import ThePaginator from "@/UI/ThePaginator.vue";

let customer = ref("");
let id = ref("");
let messages = ref("");
let total = ref("");
let Valid = ref("");

export default {
    components: {
        BaseTable,
        ThePaginator,
    },
    data() {
        return {
            messageColumns: [
                { name: "Message", key: "message", sortable: true },
                { name: "Phone Number", key: "msisdn", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Created At", key: "date", sortable: true },
            ],
            transactionColumns: [
                { name: "Phone Number", key: "msisdn", sortable: true },
                { name: "Amount", key: "amount", sortable: true },
                { name: "Reference", key: "reference", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Created At", key: "date", sortable: true },
                { name: "Actions", key: "actions", sortable: true },
            ],
            customer: customer,
            messages: "",
            transactions: [],
            links: [],
            pagination: {
                currentPage: 1,
                lastPage: 1,
            },
            id: id,
            errors: "",
            activeTab: "messages",
        };
    },
    created() {
        id = this.$route.params.id;
        this.getCustomer(id);
        this.getInMessages(id);
        this.getTransactions(id);
    },
    methods: {
        setActiveTab(tab) {
            this.activeTab = tab;
        },
        async getCustomer(id) {
            var query = "/api/customers/find/" + id;
            const response = await axios.get(query, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });
            this.customer = response.data.data;
        },
        async getInMessages(id, page = 1) {
            const response = await axios.get(
                `/api/messages/incoming/user/${id}?page=${page}`,
                {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem(
                            "token"
                        )}`,
                    },
                }
            );

            this.Valid = response.data.data.valid;
            this.total = response.data.data.total;
            this.messages = response.data.data.messages.data;
            this.links = response.data.data.messages.links;
            this.pagination.currentPage = response.data.data.messages.current_page;
            this.pagination.lastPage = response.data.data.messages.last_page;
        },

        async getTransactions(id, page = 1) {
            const response = await axios.get(
                `/api/transactions/user/${id}?page=${page}`,
                {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem(
                            "token"
                        )}`,
                    },
                }
            );
            //console.log(response.data.data);

            this.transactions = response.data.data;
            this.links = response.data.links;
            this.pagination.currentPage = response.data.current_page;
            this.pagination.lastPage = response.data.last_page;
        },


        changeDateFormat(date) {
            if (date == null) {
                return "";
            }
            return moment(date).format("DD/MM/YYYY");
        },
        fieldState(status) {
            if (status === "pending") {
                return "bg-gray-100 text-gray-700 capitalize py-1 px-3 rounded-full text-xs";
            } else if (status === "approved" || status === "valid" || status === "Valid") {
                return "bg-green-200 text-green-600 capitalize py-1 px-3 rounded-full text-xs";
            } else {
                return "bg-red-200 text-red-600 capitalize py-1 px-3 rounded-full text-xs";
            }
        },
    },
};
</script>

<style></style>
