<template>
 <section class="">
    <div class="flex flex-col">
        <div class="flex flex-row justify-between py-4">
            <div class="flex flex-col">
                <h2 class="font-semibold text-sm uppercase text-gray-500">Campaign Codes</h2>
                <small class="text-sm text-gray-500">Registered Campaign Product Codes</small>
            </div>
            <div class="flex flex-col">

                <button @click="showModal" v-if="isAdmin" class="bg-blue-500 hover:bg-blue-700 text-xs uppercase text-white font-bold py-1 px-4 mt-3 rounded">
                    Generate Codes
                </button>
                <span v-if="isAdmin">
                    <GenerateCodeModal :products="products" v-if="isModalOpen"  @close="closeModal" @submit="generateCodes" />
                </span>
            </div>
        </div>

         <!-- Table -->
         <div class=" bg-white shadow-lg ">

<div class="">
    <div class="overflow-x-auto">
        <BaseTable :columns="columns">
            <tr v-for="code in codes.data" :key="code.id" >
                    <td class="p-2 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="font-medium ml-3 text-gray-800">{{ (code.status==0) ? genCode(code.code):code.code }}</div>
                        </div>
                    </td>
                    <td class="p-2 whitespace-nowrap">
                        <div class="text-left">{{ code.product.name+" ["+code.product.liters+" Litres]" }}</div>
                    </td>
                    <td class="p-2 whitespace-nowrap">
                        <span :class="fieldState(code.status)">{{  (code.status==0) ? 'Pending':'Used' }}</span>
                    </td>
                    <td class="p-2 whitespace-nowrap">
                        <div class="text-left capitalize font-medium text-green-500">{{ code.points }} <span class="text-gray-500 text-xs">Ugx</span></div>
                    </td>
                    <td class="p-2 whitespace-nowrap">
                        <div class="text-left capitalize font-medium">{{ (code.status==1) ? code.customer.msisdn:"" }}</div>
                    </td>
                    <td class="p-2 whitespace-nowrap">
                        <div class="text-left ">{{ changeUpDateFormat(code.redeemed_at) }}</div>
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
    import GenerateCodeModal from "@/Modals/GenerateCodeModal.vue"


    let codes = ref("");
export default {
    components: {
        BaseTable,
        ThePaginator,
        GenerateCodeModal,
    },
    data(){
        return {
                columns: [
                    { name: "Code", key: "name", sortable: true },
                    { name: "Product", key: "product", sortable: true },
                    { name: "Status", key: "status", sortable: true },
                    { name: "Reward", key: "points", sortable: true },
                    { name: "Redeemed By", key: "redeemer", sortable: true },
                    { name: "Redeemed At", key: "date", sortable: true },
                ],
                codes: codes,
                isModalOpen: false,
                products: [],
                links: [],
                currentPage: 1,
                lastPage: 1,
                isAdmin: false,

            };
    },
    created() {
        this.getCodes();
        this.getProducts();
        this.isAdmin = localStorage.getItem("roles")==="admin";
        },
    methods: {
        async getCodes(page = 1) {
                const response = await axios.get(`api/codes?page=${page}`, {
                    headers: {
                         Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.codes= response.data.data;
                this.links = response.data.data.links;
                this.currentPage = response.data.data.current_page;
                this.lastPage = response.data.data.last_page;

            },
        async getProducts(){
            const response = await axios.get("/api/products", {
                    headers: {
                         Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.products= response.data.data.data;

        },
        changeDateFormat(date) {
            if (date == null) {
                return "";
            }
            return moment(date).format("DD/MM/YYYY");
        },
        changeUpDateFormat(date) {
            if (date == null) {
                return "";
            }
            return moment(date).format("DD/MM/YYYY HH:mm:ss");
        },
        showMore(page) {
            this.getCodes(page);
        },
        showModal() {
            this.isModalOpen = true;
        },
        closeModal() {
            this.isModalOpen = false;
        },

        generateCodes: async function(codeGen) {
            const headers = {
                    'Authorization': `Bearer ${localStorage.getItem("token")}`,
                }
                const response = await axios.post('/api/codes/generate', codeGen, { headers })
                .then(response => {
                    this.message = response.data.message;
                    this.getCodes();
                    this.closeModal();
                }).catch(error => {

                });
        },
        genCode(code) {
            return code.slice(0,4)+"XXXX";
        },
        fieldState(status) {
                if (status == 0) {
                    return "bg-yellow-200 text-yellow-600 capitalize py-1 px-3 rounded-full text-xs";
                } else if (status == 1) {
                    return "bg-green-200 text-green-600 capitalize py-1 px-3 rounded-full text-xs";
                } else {
                    return "bg-red-200 text-red-600 capitalize py-1 px-3 rounded-full text-xs";
                }
            },

    }


}
</script>

<style>

</style>
