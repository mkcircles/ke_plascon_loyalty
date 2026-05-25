<template>
    <section class="">
        <div class="flex flex-row space-x-4 mb-8">
            <div class="basis-2/5 gap-6 -ml-4 pt-4 p-2">
                <h3 class="text-xl uppercase text-red-400 font-semibold mb-2.5">{{ dealer.dealer_name }}</h3>
                <p class="-mt-1 text-gray-500 font-sans leading-normal text-sm">
                    <strong>Phone number</strong>: {{ dealer.dealer_phone }}<br/>
                    <strong>Email</strong>: {{ dealer.dealer_email }}<br/>
                    <strong>Location</strong>: {{ dealer.dealer_location }}
                </p>


            </div>
            <div class="basis-1/5 gap-6 bg-blue-100 rounded p-4">
                <div class="flex flex-row -mx-3">
                    <div class="flex-none w-2/3 max-w-full px-3">
                        <div>
                            <p class="mb-0 font-sans font-semibold leading-normal text-sm">
                                Available Stock
                            </p>
                            <p class="mb-0 text-3xl pt-4 mx-auto ">
                                {{ dealer.wallet.accessible_balance }}
                            </p>
                        </div>
                    </div>
                    <div class="px-3 text-right basis-1/3"></div>
                </div>
            </div>
            <div class="basis-1/5 gap-6 bg-blue-100 rounded p-4">
                <div class="flex flex-row -mx-3">
                    <div class="flex-none w-2/3 max-w-full px-3">
                        <div>
                            <p class="mb-0 font-sans font-semibold leading-normal text-sm">
                                No. Of Transactions
                            </p>
                            <p class="mb-0 text-3xl pt-4 mx-auto ">
                                {{ transactions.length }}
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
                            <p
                                class="mb-0 font-sans font-semibold leading-normal text-sm"
                            >
                                Staff Members
                            </p>
                            <p class="mb-0 text-3xl pt-4 mx-auto ">
                                {{ dealer.staffs.length }}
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

            <div class="container mx-auto">
                <ul class="flex flex-wrap -mb-px text-sm font-medium border-b border-gray-200 dark:border-gray-700">
                    <li>
                        <button
                            @click="activeTabOne"
                            class="inline-block py-2 px-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                        >
                            TRANSACTIONS
                        </button>
                    </li>
                    <li>
                        <button
                            @click="activeTabTwo"
                            class="inline-block py-2 px-4 text-orange-400 border-b-2 rounded-t-lg hover:text-orange-600 hover:border-orange-300 dark:hover:text-orange-300"
                        >
                            PURCHASES
                        </button>
                    </li>
                    <li>
                        <button
                            @click="activeTabThree"
                            class="inline-block py-2 px-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                        >
                            SALES
                        </button>
                    </li>
                    <li>
                        <button
                            @click="activeTabFour"
                            class="inline-block py-2 px-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                        >
                            STAFF
                        </button>
                    </li>
                </ul>
                <div class="p-2 mt-4 bg-white">
                    <div v-show="tab === 1">
                        <div class="flex flex-row justify-between py-4">
                            <div class="flex flex-col">
                                <h2 class="font-semibold text-sm uppercase text-gray-700">
                                    {{ dealer.dealer_name}} TRANSACTIONS
                                </h2>
                            </div>
                            <div class="mr-2 mt-1">

                            </div>
                        </div>

                        <BaseTable :columns="transactionColumns">
                            <tr v-if="transactions.length === 0">
                                <td colspan="6" class="text-center">No Registered Transactions</td>
                            </tr>
                            <tr v-else v-for="transaction in transactions" :key="transaction.id">
                                <td class="py-2 pl-3 capitalize">{{ transaction.transaction_type }}</td>
                                <td>{{ transaction.transaction_amount }}</td>
                                <td>{{ transaction.initiator }}</td>
                                <td>{{ transaction.user_reference }}</td>
                                <td>{{ transaction.transaction_description }}</td>
                                <td>{{ changeDateFormat(transaction.created_at,'time') }}</td>
                            </tr>
                        </BaseTable>
                    </div>
                    <div v-show="tab === 2">
                        <div class="flex flex-row justify-between py-4">
                            <div class="flex flex-col">
                                <h2 class="font-semibold text-sm uppercase text-gray-700">
                                    PURCHASES BY {{ dealer.dealer_name}}
                                </h2>

                            </div>
                            <div class="flex flex-col"></div>
                        </div>

                        <!-- Table -->
                        <div class="bg-white">
                            <div class="overflow-x-auto">
                            <!-- Parse the dealer id to the sales table-->
                                <SalesTable />
                            </div>
                        </div>
                    </div>
                    <div v-show="tab === 3">
                        Sales Tab
                    </div>
                    <div v-show="tab === 4">
                        <div class="flex flex-row justify-between py-4">
                            <div class="flex flex-col">
                                <h2 class="font-semibold text-sm uppercase text-gray-700">
                                    {{ dealer.dealer_name}} TEAM MEMBERS
                                </h2>
                            </div>
                            <div class="mr-2 mt-1">
                                <button @click="showModal" class="block text-blue-500  font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="button">
                                    + Add New Staff
                                </button>
                                <span>
                                    <CreateStaffModal :dealer="id" v-if="isModalOpen"  @close="closeModal" @submit="createStaff" />
                                </span>
                            </div>
                        </div>

                            <BaseTable :columns="staffColumns">
                                <tr v-if="staffs.length === 0">
                                    <td colspan="6" class="text-center">No Registered Staff</td>
                                </tr>
                                <tr v-else v-for="staff in staffs" :key="staff.id">
                                    <td>{{ staff.staff_name }}</td>
                                    <td>{{ staff.phone_number }}</td>
                                    <td class="capitalize">{{ staff.status }}</td>
                                    <td>{{ changeDateFormat(staff.created_at,'time') }}</td>
                                    <td>
                                        <button @click="updateStaffStatus(staff.id)" class="text-green text-sm px-5 py-2.5 text-center" type="button">
                                            {{ staff.status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                        <button @click="deleteStaff(staff.id)" class="text-red-500 text-sm px-5 py-2.5 text-center" type="button">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </BaseTable>


                    </div>
                </div>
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
import SalesTable from "./Partials/SalesTable.vue";
import CreateStaffModal from "@/Modals/CreateStaffModal.vue";

let dealer = ref("");
let id = ref("");
let messages = ref("");
let total = ref("");
let Valid = ref("");

export default {
    components: {
        BaseTable,
        ThePaginator,
        SalesTable,
        CreateStaffModal,
    },
    data() {
        return {
            columns: [
                { name: "Message", key: "message", sortable: true },
                { name: "Phone Number", key: "product", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Created At", key: "date", sortable: true },
            ],
            staffColumns: [
                { name: "Staff Name", key: "staff_name", sortable: true },
                { name: "Phone Number", key: "phone_number", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Date Added", key: "date", sortable: true },
                { name: "Actions", key: "actions", sortable: false}
            ],
            transactionColumns: [
                { name: "Transaction Type", key: "transaction_type", sortable: true },
                { name: "Quantity", key: "transaction_amount", sortable: true },
                { name: "Initiator", key: "initiator", sortable: true },
                { name: "Beneficiary", key: "receiver", sortable: true },
                { name: "Description", key: "transaction_description", sortable: true },
                { name: "Date", key: "date", sortable: true },
                { name: "Actions", key: "actions", sortable: false}
            ],
            dealer: dealer,
            messages: "",
            links: [],
            currentPage: 1,
            lastPage: 1,
            id: id,
            errors: "",
            tab: 1,
            isModalOpen: false,
            staffs: [],
            transactions: [],
        };
    },
    created() {
        id = this.$route.params.id;
        this.getDealer(id);
        this.getDealerTransactions(id);

    },
    methods: {
        activeTabOne() {
            this.tab = 1;
        },
        activeTabTwo() {
            this.tab = 2;
        },
        activeTabThree() {
            this.tab = 3;
        },
        activeTabFour() {
            this.tab = 4;
        },
        async getDealer(id) {
            var query = "/api/dealer/" + id;
            const response = await axios.get(query, {
                headers: { Authorization: `Bearer ${localStorage.getItem("token")}`, },
            });
            this.dealer = response.data.data;
            this.staffs = response.data.data.staffs;
        },

        async getDealerTransactions(id) {
            var query = "/api/dealer/transactions/" + id;
            const response = await axios.get(query, {
                headers: { Authorization: `Bearer ${localStorage.getItem("token")}`, },
            });
            this.transactions = response.data.data;
            console.log(this.transactions);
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
            } else if (status === "approved") {
                return "bg-green-200 text-green-600 capitalize py-1 px-3 rounded-full text-xs";
            } else {
                return "bg-red-200 text-red-600 capitalize py-1 px-3 rounded-full text-xs";
            }
        },
        showModal() {
            this.isModalOpen = true;
        },
        closeModal() {
            this.isModalOpen = false;
        },
        createStaff(data) {
            //this.isModalOpen = false;
            var staff = {
                staff_name: data.staff_name,
                phone_number: data.phone_number,
                dealer_id: this.dealer.id
            };

            axios
                .post("/api/staff/create", staff, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                })
                .then((response) => {
                    this.isModalOpen = false;
                    console.log("Staff created", this.id);
                    this.getDealer(staff.dealer_id);
                    this.tab = 4;
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },

        updateStaffStatus(id) {
            axios
                .get("/api/staff/status/" + id, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                })
                .then((response) => {
                    this.getDealer(this.dealer.id);
                    this.tab = 4;
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },

        deleteStaff(id) {
            axios
                .delete("/api/staff/delete/" + id, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                })
                .then((response) => {
                    this.getDealer(this.dealer.id);
                    this.tab = 4;
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },
    },
};
</script>

<style></style>
