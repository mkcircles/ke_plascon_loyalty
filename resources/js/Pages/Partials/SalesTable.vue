<script>

import axios from 'axios'
import BaseTable from "../../UI/BaseTable.vue";
import ThePaginator from "../../UI/ThePaginator.vue";
import moment from "moment/moment";

export default {
    components: {BaseTable, ThePaginator},
    data() {
        return {
            salesColumns: [
                {name: "Date", key: "date", sortable: true},
                {name: "Invoice Number", key: "invoice", sortable: true},
                {name: "Transaction Amount", key: "amount", sortable: true},
                {name: "Points Awarded", key: "points", sortable: true},
                {name: "Awarded By", key: "awarder", sortable: true},
                {name: "Created At", key: "date", sortable: true},
            ],
            sales: [],
            links: [],
            currentPage: 1,
            lastPage: 1,
        }
    },

    mounted() {
        let id = document.URL.split("/").pop();
        this.dealerId = id;
        this.getsales()
    },

    methods: {
        async getsales(page = 1) {
            var query = `/api/sales/dealer/${this.dealerId}?page=`+page;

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
        changeDateFormat(date, format='date') {
            if (date == null) {
                return "";
            }else{
                if(format == 'time'){
                    return moment(date).format("DD/MM/YYYY hh:mm A");
                }else{
                    return moment(date).format("DD/MM/YYYY");
                }
            }
        },
        showMore(page) {
            this.getsales(page);
        },
    },

}
</script>

<template>
    <div>
        <BaseTable :columns="salesColumns">
                <tr v-if="sales.length === 0">
                    <td colspan="6" class="text-center">No sales found</td>
                </tr>
                <tr v-else v-for="sale in sales" :key="sale.id">
                    <td class="p-2 whitespace-nowrap">{{ changeDateFormat(sale.transaction_date) }}</td>
                    <td>{{ sale.invoice_number }}</td>
                    <td>{{ Intl.NumberFormat().format(sale.transaction_amount) }}</td>
                    <td>{{ Intl.NumberFormat().format(sale.points_awarded) }}</td>
                    <td>{{ sale.user.name }}</td>
                    <td>{{ changeDateFormat(sale.created_at,'time') }}</td>
                </tr>
        </BaseTable>
    </div>
    <div class="flex justify-center my-5">
        <ThePaginator :links="links" :currentPage="currentPage" :lastPage="lastPage" @pagechanged="showMore" />
    </div>

</template>
