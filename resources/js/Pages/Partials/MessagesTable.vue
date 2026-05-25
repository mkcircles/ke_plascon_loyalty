<template>

    <BaseTable :columns="messageColumns">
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

    <div class="flex justify-center my-5">
        <ThePaginator :links="links" :currentPage="currentPage" :lastPage="lastPage" @pagechanged="showMore" />
    </div>

</template>
<script setup>
import { onBeforeMount, ref } from "vue";
import axios from "axios";
import moment from "moment";
import BaseTable from "@/UI/BaseTable.vue";
import ThePaginator from "@/UI/ThePaginator.vue";

const props = defineProps({
    id: {
        type: Number,
        required: true,
    },
});

const messages = ref([]);
const links = ref([]);
const currentPage = ref(1);
const lastPage = ref(1);
const Valid = ref(0);
const total = ref(0);
const page = ref(0);

onBeforeMount(() => {
    getInMessages(props.id, page.value);
});


const messageColumns = [
    { name: "Message", key: "message", sortable: true },
    { name: "Phone Number", key: "msisdn", sortable: true },
    { name: "Status", key: "status", sortable: true },
    { name: "Created At", key: "date", sortable: true },
];

const showMore = (page) => {
    getInMessages(props.id, page);
};

const getInMessages = async (id, page) => {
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

    Valid.value = response.data.data.valid;
    total.value = response.data.data.total;
    messages.value = response.data.data.messages.data;
    links.value = response.data.data.messages.links;
    currentPage.value = response.data.data.messages.current_page;
    lastPage.value = response.data.data.messages.last_page;
}

const changeDateFormat = (date) => {
    if (date == null) {
        return "";
    }
    return moment(date).format("DD/MM/YYYY");
};
const fieldState = (status) => {
    if (status === "pending") {
        return "bg-gray-100 text-gray-700 capitalize py-1 px-3 rounded-full text-xs";
    } else if (status === "approved") {
        return "bg-green-200 text-green-600 capitalize py-1 px-3 rounded-full text-xs";
    } else {
        return "bg-red-200 text-red-600 capitalize py-1 px-3 rounded-full text-xs";
    }
}


</script>