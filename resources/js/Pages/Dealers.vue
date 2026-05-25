<template>
    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">
                        Registered Dealers
                    </h2>
                    <small class="text-sm text-gray-500">Painters that have interacted with the Painters
                        Program</small>
                </div>

                <div class="flex flex-col ">
                    <div class="flex flex-row justify-between py-4">

                        <div class="flex flex-row">
                            <input type="text"
                                   class="bg-gray-200 w-72 appearance-none border-2 border-gray-200 rounded text-xs px-4 mr-1 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500"
                                   v-model="search" placeholder="Search Dealers by name or location" />
                        </div>
                        <div class="mr-2 mt-1">
                            <button @click="showModal" v-if="isAdmin" class="block text-blue-500  font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="button">
                                + Add New Dealer
                            </button>
                            <span v-if="isAdmin">
                                <CreateDealerModal :dealers="dealers" v-if="isModalOpen"  @close="closeModal" @submit="createDealer" />
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-lg">
                <div class="">
                    <div class="overflow-x-auto">
                        <div class="w-full flex py-3 flex-row text-xs font-semibold uppercase text-gray-100 bg-gray-700">
                            <div class="w-3/12 pl-3">BUSINESS NAME</div>
                            <div class="w-2/12 pl-3">LOCATION</div>
                            <div class="w-1/12 pl-3">DISTRICT</div>
                            <div class="w-2/12 pl-3">PHONE NUMBER</div>
                            <div class="w-1/12 pl-3">CLOSING STOCK</div>
                            <div class="w-1/12 pl-3">STATUS</div>
                            <div class="w-2/12 pl-3">ACTION</div>
                        </div>
                        <div v-for="dealer in dealers" :key="dealer.id">
                            <div class="w-full flex py-2 flex-row text-xs text-black border-b border-gray-300">
                                <div class="w-3/12 pl-3 font-semibold">{{ dealer.dealer_code +' - '+dealer.dealer_name }}</div>
                                <div class="w-2/12 pl-3">{{ dealer.dealer_location }}</div>
                                <div class="w-1/12 pl-3">{{ dealer.dealer_district }}</div>
                                <div class="w-2/12 pl-3">{{ dealer.dealer_phone }}</div>
                                <div class="w-1/12 pl-3">
                                    {{ Intl.NumberFormat().format(dealer.wallet.accessible_balance) }}
                                    <span class="text-gray-500">Buckets</span>
                                </div>
                                <div class="w-1/12 pl-3">
                                    <span :class="fieldState(dealer.status)">{{ dealer.status }}</span>
                                </div>
                                <div class="w-2/12 pl-3">
                                    <div class="text-left capitalize font-medium">
                                        <router-link :to="{ name: 'dealer', params: { id: dealer.id } }"
                                                     class="text-xs text-blue-500 font-bold px-2 ml-4">
                                            View
                                        </router-link>
                                        <span  v-if="isAdmin">

                                        <button v-if="dealer.status == 'pending'" @click="
                                            updateDealerStatus(
                                                dealer.id,
                                                'approved',
                                                this.currentPage
                                            )
                                        " class="text-xs text-green-500 py-1 px-4 rounded">
                                            Approve
                                        </button>
                                        <button v-if="dealer.status == 'approved'" @click="
                                            updateDealerStatus(
                                                dealer.id,
                                                'rejected',
                                                this.currentPage
                                            )
                                        " class="text-xs text-orange-600 py-1 px-4 rounded">
                                            Reject
                                        </button>

                                        <button v-if="
                                            dealer.status == 'suspended'
                                        " @click="
                                            updateDealerStatus(
                                                dealer.id,
                                                'approved',
                                                this.currentPage
                                            )
                                        " class="text-xs text-green-500 py-1 px-4 rounded">
                                            Activate
                                        </button>
                                        <button v-if="dealer.status == 'pending'" @click="
                                            deleteDealer(
                                                dealer.id,
                                                this.currentPage
                                            )
                                        " class="text-xs text-red-500 py-1 px-4">

                                            Delete
                                        </button>
                                            </span>
                                    </div>
                                </div>
                            </div>
                            <div v-if="dealer.subdealers && dealer.subdealers.length > 0" >
                                <div v-for="subdealer in dealer.subdealers" :key="subdealer.id" class="w-full flex py-2 flex-row text-xs text-gray-700 border-b border-gray-300">
                                    <div class="w-3/12 pl-10 text-gray-500 font-semibold">{{ subdealer.dealer_name }}</div>
                                    <div class="w-2/12 pl-3">{{ subdealer.dealer_location }}</div>
                                    <div class="w-1/12 pl-3">{{ subdealer.dealer_district }}</div>
                                    <div class="w-2/12 pl-3">{{ subdealer.dealer_phone }}</div>
                                    <div class="w-1/12 pl-3">
                                        {{ Intl.NumberFormat().format(subdealer.wallet.accessible_balance) }}
                                        <span class="text-gray-500">Buckets</span>
                                    </div>
                                    <div class="w-1/12 pl-3">
                                        <span :class="fieldState(subdealer.status)">{{ subdealer.status }}</span>
                                    </div>
                                    <div class="w-2/12 pl-3">
                                        <div class="text-left capitalize font-medium">
                                            <router-link :to="{ name: 'dealer', params: { id: subdealer.id } }"
                                                         class="text-xs text-blue-500 font-bold px-2 ml-4">
                                                View
                                            </router-link>
                                            <span  v-if="isAdmin">

                                        <button v-if="subdealer.status == 'pending'" @click="
                                            updateDealerStatus(
                                                subdealer.id,
                                                'approved',
                                                this.currentPage
                                            )
                                        " class="text-xs text-green-500 py-1 px-4 rounded">
                                            Approve
                                        </button>
                                        <button v-if="subdealer.status == 'approved'" @click="
                                            updateDealerStatus(
                                                subdealer.id,
                                                'rejected',
                                                this.currentPage
                                            )
                                        " class="text-xs text-orange-600 py-1 px-4 rounded">
                                            Reject
                                        </button>

                                        <button v-if="
                                            subdealer.status == 'suspended'
                                        " @click="
                                            updateDealerStatus(
                                                subdealer.id,
                                                'approved',
                                                this.currentPage
                                            )
                                        " class="text-xs text-green-500 py-1 px-4 rounded">
                                            Activate
                                        </button>
                                        <button v-if="subdealer.status == 'pending'" @click="
                                            deleteDealer(
                                                subdealer.id,
                                                this.currentPage
                                            )
                                        " class="text-xs text-red-500 py-1 px-4">

                                            Delete
                                        </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>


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
import CreateDealerModal from "@/Modals/CreateDealerModal.vue";
import {toNumber} from "@vue/shared";

let dealers = ref("");
let search = ref("");
export default {
    components: {
        BaseTable,
        ThePaginator,
        CreateDealerModal,
    },
    data() {
        return {
            columns: [
                { name: "Business Name", key: "name", sortable: true },
                // { name: "Category", key: "category", sortable: true},
                { name: "Location", key: "status", sortable: true },
                { name: "Phone Number", key: "product", sortable: true },
                { name: "Closing Stock", key: "points", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Action", key: "action", sortable: true },
            ],
            dealers: dealers,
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
    beforeMount() {
        this.getDealers();
    },

    created() {
        this.isAdmin = localStorage.getItem("roles")==="admin";

    },
    watch: {
        search: function (val) {
            this.search = val;
            //Check if the search is not empty
            if (this.search != '') {
                this.getDealers();
            }
        },
    },

    methods: {
        toNumber,
        async getDealers(page = 1) {
            if (this.search != '' && this.search != null){
                var query = 'api/dealers' + '?page=' + page + '&search=' + this.search;
            }
            else
                var query = 'api/dealers' + '?page=' + page;

            const response = await axios.get(query, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });
            this.dealers = response.data.data.data;
            console.log(this.dealers);
            this.links = response.data.data.links;
            this.currentPage = response.data.data.current_page;
            this.lastPage = response.data.data.last_page;
        },

        getParentName: async function (id) {
            let parent = axios.get('api/dealer/' + id, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            }).then((response) => {
                console.log(response.data.data.dealer_name);
                return response.data.data.dealer_name;
            });
            return "Unknown";

        },
        createDealer: async function(dealer) {
            //Add the registered_by field
            dealer.registered_by = localStorage.getItem("user_id");
            const headers = {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            };
            const response = await axios
                .post("/api/dealer/create", dealer, { headers })
                .then((response) => {
                    this.getDealers();
                    this.closeModal();
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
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
            this.getDealers(page);
        },
        fieldState(status) {
            if (status === "pending") {
                return "text-gray-700 capitalize text-xs";
            } else if (status === "approved") {
                return "text-green-600 capitalize text-xs";
            } else {
                return "text-red-600 capitalize text-xs";
            }
        },
        updateDealerStatus: async function (id, status, page) {
            const headers = {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            };
            let params = {
                id: id,
                status: status,
            };
            const response = await axios
                .get("/api/dealer/status/" + id + "/" + status, {
                    headers,
                })
                .then((response) => {
                    this.getDealers(page);
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },
        deleteDealer: async function (id, page) {

            const headers = {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            };

            const response = await axios
                .get("/api/dealer/delete/" + id, { headers })
                .then((response) => {
                    this.getDealers(page);
                })
                .catch((error) => {
                    this.errors = error.response.data.errors;
                });
        },




    },
};
</script>

<style></style>





