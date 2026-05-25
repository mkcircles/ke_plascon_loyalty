<template>
    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">
                        Registered sales
                    </h2>
                    <small class="text-sm text-gray-500">Reward dealers with points for sales made</small>
                </div>

                <div class="flex flex-col ">
                    <div class="flex flex-row justify-between py-4">

                        <div class="flex flex-row">
                            <input type="text"
                                   class="bg-gray-200 w-72 appearance-none border-2 border-gray-200 rounded text-xs px-4 mr-1 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500"
                                   v-model="search" placeholder="Search by Invoice Number or transaction date" />
                        </div>
                        <div class="mr-2 mt-1">
                            <button @click="showModal" v-if="canCreate" class="block text-blue-500 font-bold rounded-lg text-sm px-3 py-2.5 text-center" type="button">
                                + Record Sale
                            </button>
                            <span v-if="canCreate">
                                <CreateSaleModal :dealers="dealers" v-if="isModalOpen"  @close="closeModal" @submit="createSale" />
                            </span>
                        </div>
                        <div class="mr-2 mt-1">
                            <button @click="showModal" v-if="canCreate" class="block text-orange-500 font-bold rounded-lg text-sm px-3 py-2.5 text-center" type="button">
                                Upload Sales
                            </button>
                            <span v-if="canCreate">
                                <CreateSaleModal :dealers="dealers" v-if="isModalOpen"  @close="closeModal" @submit="createSale" />
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-lg">
                <div class="">
                    <div class="overflow-x-auto">
                        <BaseTable :columns="columns">
                            <tr v-for="sale in sales" :key="sale.id">
                                <td class="p-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="font-medium ml-3 mr-2 capitalize text-gray-800">
                                            <router-link :to="{ name: 'dealer', params: { id: sale.dealer.id } }"
                                                         class=" text-blue-500 px-2 ml-2">
                                                {{ sale.dealer.dealer_code+' - '+sale.dealer.dealer_name }}
                                            </router-link>
                                        </div>

                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">
                                        {{ sale.invoice_number }}
                                    </div>
                                </td>
<!--                                <td class="p-2 whitespace-nowrap">-->
<!--                                    <div class="text-left">-->
<!--                                        {{ Intl.NumberFormat().format(sale.transaction_amount) }}-->
<!--                                    </div>-->
<!--                                </td>-->

                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">{{ sale.points_awarded }} <span class="text-gray-500 text-xs">Buckets</span></div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <span >{{ sale.transaction_date }}</span>
                                </td>

                                <td class="p-2 whitespace-nowrap">
                                    <span >{{ sale.user.name }}</span>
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
import CreateSaleModal from "@/Modals/CreateSaleModal.vue";
import {toNumber} from "@vue/shared";

let sales = ref("");
let dealers = ref("");
let search = ref("");
export default {
    components: {
        BaseTable,
        ThePaginator,
        CreateSaleModal,
    },
    data() {
        return {
            columns: [
                { name: "Dealer Name", key: "name", sortable: true },
                // { name: "Category", key: "category", sortable: true},
                { name: "Invoice Number", key: "invoice", sortable: true },
                //{ name: "Transaction Amount", key: "amount", sortable: true },
                { name: "Quantity Bought", key: "points", sortable: true },
                { name: "Transaction Date", key: "date", sortable: true },
                { name: "Awarded By", key: "awarded_by", sortable: true },
            ],
            sales: sales,
            isModalOpen: false,
            message: "",
            errors: "",
            links: [],
            currentPage: 1,
            lastPage: 1,
            products: [],
            search: search,
            canCreate: false,
            dealers: dealers,
        };
    },
    beforeMount() {
        this.getDealers();
    },
    created() {
        this.getsales();
        //Check if user role is in admin or staff
        this.canCreate = localStorage.getItem("roles")==="admin" || localStorage.getItem("roles")==="staff";
    },
    watch: {
        search: function (val) {
            this.search = val;
            //Check if the search is not empty
            if (this.search != '') {
                this.getsales();
            }
        },
    },

    methods: {
        toNumber,
        async getsales(page = 1) {
            if (this.search != '' && this.search != null){
                var query = 'api/sales' + '?page=' + page + '&search=' + this.search;
            }
            else
                var query = 'api/sales' + '?page=' + page;

            const response = await axios.get(query, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });
            this.sales = response.data.data.data;
            this.links = response.data.data.links;
            this.currentPage = response.data.data.current_page;
            this.lastPage = response.data.data.last_page;
        },
        async getDealers() {

            const response = await axios.get("api/dealers/list", {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });
            this.dealers = response.data.data;
        },

        createSale: async function(sale) {
            //Add the registered_by field
            sale.awarded_by = localStorage.getItem("user_id");
            const headers = {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            };
            const response = await axios
                .post("/api/sales", sale, { headers })
                .then((resp) => {
                    this.getsales();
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
            this.getsales(page);
        },





    },
};
</script>

<style></style>





