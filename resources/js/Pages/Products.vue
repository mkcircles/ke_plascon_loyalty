<template>

    <section class="">
    <div class="flex flex-col">
        <div class="flex flex-row justify-between py-4">
            <div class="flex flex-col">
                <h2 class="font-semibold text-sm uppercase text-gray-500">campaign products</h2>
                <small class="text-sm text-gray-500">Registered Participating Products</small>
            </div>
            <div class="flex flex-col">

                <button @click="showModal" v-if="isAdmin" class="bg-blue-500 hover:bg-blue-700 text-xs uppercase text-white font-bold py-1 px-4 mt-3 rounded">
                    Add Product
                </button>
                <span v-if="isAdmin" >
                    <CreateProductModal v-if="isModalOpen" @close="closeModal" @submit="createProduct" />
                </span>



            </div>
        </div>

        <!-- Table -->
        <div class=" bg-white shadow-lg ">

            <div class="">
                <div class="overflow-x-auto">
                    <BaseTable :columns="columns">
                        <tr v-for="product in products" :key="product.id" >
                                <td class="p-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="font-medium ml-3 text-gray-800">{{ product.name }}</div>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">{{ product.description }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize ">{{ product.code }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium text-green-500">{{ product.liters }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium text-green-500">{{ product.points }} <span class="text-gray-500 text-xs">Ugx</span></div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium text-green-500">{{ product.codes_count }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left ">{{ changeDateFormat(product.created_at) }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
<!--                                    <div class="text-sm text-center">-->
<!--                                        <a href="#"  class="text-blue-500 mx-3 hover:text-blue-600">View</a>-->
<!--                                    </div>-->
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
    import CreateProductModal from "@/Modals/CreateProductModal.vue"


    let products = ref("");
    let message = ref("");
    let errors = ref("");


    export default {
        components: {
            BaseTable,
            ThePaginator,
            CreateProductModal,
        },
        data() {
            return {
                columns: [
                { name: "Product Name", key: "name", sortable: true },
                { name: "Description", key: "description", sortable: true },
                { name: "Code", key: "code", sortable: true },
                { name: "Litres", key: "litres", sortable: true },
                { name: "Reward", key: "points", sortable: true },
                { name: "Codes Count", key: "count", sortable: true },
                { name: "Created At", key: "date", sortable: true },
                { name: "Action", key: "action", sortable: false },
                ],
                products: products,
                isModalOpen: false,
                message: "",
                errors: "",
                links: [],
                currentPage: 1,
                lastPage: 1,
                isAdmin: false,

            };
        },
        created() {
            this.getProducts();
            this.isAdmin = localStorage.getItem("roles")==="admin";
        },
        methods: {
            async getProducts(page=1) {
                const response = await axios.get(`api/products?page=${page}`, {
                    headers: {
                         Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.products= response.data.data.data;
                this.links = response.data.data.links;
                this.currentPage = response.data.data.current_page;
                this.lastPage = response.data.data.last_page;
            },
            changeDateFormat(date) {
                var momentDate = moment(date)
                return momentDate.format("YYYY-MM-DD hh:mm:ss");
            },
            showMore(page) {
                this.getProducts(page);
            },
            showModal() {
                this.isModalOpen = true;
            },
            closeModal() {
                this.isModalOpen = false;
            },

            createProduct: async function(product) {
                //Call the API to create the product
                const headers = {
                    'Authorization': `Bearer ${localStorage.getItem("token")}`,
                }
                const response = await axios.post('/api/products', product, { headers })
                .then(response => {
                    console.log(response);
                    this.message = response.data.message;
                    this.getProducts();
                    this.closeModal();
                }).catch(error => {

                });
            },

        },

    };
</script>

<style>

</style>
