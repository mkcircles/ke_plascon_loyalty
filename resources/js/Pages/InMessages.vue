<template>
    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">
                        Incoming Messages
                    </h2>
                    <small class="text-sm text-gray-500"
                        >Messages received from the customers</small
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
                        <tr v-for="message in messages" :key="message.id">
                            <td class="p-2 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="font-medium ml-3 text-gray-800">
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

let messages = ref("");
export default {
    components: {
        BaseTable,
        ThePaginator,
    },
    data() {
        return {
            columns: [
                { name: "Message", key: "message", sortable: true },
                { name: "Phone Number", key: "product", sortable: true },
                { name: "Status", key: "status", sortable: true },
                { name: "Created At", key: "date", sortable: true },
            ],
            messages: messages,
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
        this.getInMessages();
    },
    methods: {
        async getInMessages(page = 1) {
            const response = await axios.get(
                `/api/messages/incoming?page=${page}`,
                {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem(
                            "token"
                        )}`,
                    },
                }
            );
            this.messages = response.data.data.data;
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
            if (status === "pending" || status === "Pending") {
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
