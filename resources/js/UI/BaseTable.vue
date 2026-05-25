<template>
    <table class="table-auto w-full">
        <thead class="text-xs font-semibold uppercase text-gray-100 bg-gray-700">
            <tr>
                <th
                    v-for="th in tableHeader"
                    :key="th"
                    class="p-2 text-left  whitespace-nowrap"
                >
                    {{ th.name }}
                </th>
            </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                <slot />
            </tbody>
    </table>
</template>

<script>
export default {
    name: 'BaseTable',
    props: {
        columns: {
            type: Array,
            required: true
        }
    },
    computed: {
        tableHeader() {
            return this.columns || [];
        },

    },
    methods: {
        fieldState(status) {
            if (status === "pending") {
                return "bg-yellow-200 text-yellow-600 py-1 px-3 rounded-full text-xs";
            } else if (status === "used") {
                return "bg-green-200 text-green-600 py-1 px-3 rounded-full text-xs";
            } else {
                return "bg-blue-200 text-blue-600 py-1 px-3 rounded-full text-xs";
            }
        },
    },

}
</script>

<style>

</style>
