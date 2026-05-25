<template>
    <h1>Dashboard</h1>

    <div v-if="summary.data" class="grid grid-cols-1 gap-6 mb-6 w-full xl:grid-cols-2 2xl:grid-cols-4">

        <div class="bg-white  p-4 ">
            <div class="flex flex-col ">
                <a href="#" class="block rounded-lg p-4 ">
                    <div class="mt-2">
                        <dl>
                            <div>
                                <dt class="sr-only">Statistics</dt>
                                <dd class="font-medium">Project Statistics</dd>
                            </div>
                        </dl>
                        <hr />
                        <div class="mt-6 flex items-center gap-8 text-xs">
                            <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="h-4 w-4 text-green-700">
                                    <path
                                        d="M12.378 1.602a.75.75 0 00-.756 0L3 6.632l9 5.25 9-5.25-8.622-5.03zM21.75 7.93l-9 5.25v9l8.628-5.032a.75.75 0 00.372-.648V7.93zM11.25 22.18v-9l-9-5.25v8.57a.75.75 0 00.372.648l8.628 5.033z" />
                                </svg>

                                <div class="mt-1.5 sm:mt-0">
                                    <p class="text-gray-500">Products Registered</p>
                                    <p class="font-medium">{{ formatNumber(summary.data[1].products) }}</p>
                                </div>
                            </div>
                            <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">
                                <svg class="h-4 w-4 text-indigo-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                                <div class="mt-1.5 sm:mt-0">
                                    <p class="text-gray-500">Codes Generated</p>

                                    <p class="font-medium">{{ formatNumber(summary.data[1].codes) }}</p>
                                </div>
                            </div>
                            <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                </svg>
                                <div class="mt-1.5 sm:mt-0">
                                    <p class="text-gray-500">Codes Received</p>

                                    <p class="font-medium">{{ formatNumber(summary.data[1].inmessages) }}</p>
                                </div>
                            </div>
                            <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="h-4 w-4 text-red-400">
                                    <path
                                        d="M19.5 22.5a3 3 0 003-3v-8.174l-6.879 4.022 3.485 1.876a.75.75 0 01-.712 1.321l-5.683-3.06a1.5 1.5 0 00-1.422 0l-5.683 3.06a.75.75 0 01-.712-1.32l3.485-1.877L1.5 11.326V19.5a3 3 0 003 3h15z" />
                                    <path
                                        d="M1.5 9.589v-.745a3 3 0 011.578-2.641l7.5-4.039a3 3 0 012.844 0l7.5 4.039A3 3 0 0122.5 8.844v.745l-8.426 4.926-.652-.35a3 3 0 00-2.844 0l-.652.35L1.5 9.59z" />
                                </svg>
                                <div class="mt-1.5 sm:mt-0">
                                    <p class="text-gray-500">Codes Redeemed</p>

                                    <p class="font-medium">{{ formatNumber(summary.data[1].redeemed) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

            </div>



        </div>
        <!--Graph of Messages Received-->
        <div class="bg-white  p-4 ">

            <div class="flex items-center">
                <div class="flex flex-col ">
                    <a href="#" class="block rounded-lg p-4 ">
                        <div class="mt-2">
                            <dl>
                                <div>
                                    <dt class="sr-only">Statistics</dt>
                                    <dd class="font-medium">Painters Statistics</dd>
                                </div>
                            </dl>
                            <div class="mt-6 flex items-center gap-8 text-xs">
                                <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="h-4 w-4 text-indigo-700">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                                    </svg>


                                    <div class="mt-1.5 sm:mt-0">
                                        <p class="text-gray-500">Total Registered</p>

                                        <p class="font-medium">{{ formatNumber(summary.data[0].total) }}</p>
                                    </div>
                                </div>

                                <!--                            <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">-->
                                <!--                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 text-indigo-700">-->
                                <!--                                    <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.49 4.49 0 013.497-1.307zm7.007 6.387a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />-->
                                <!--                                </svg>-->


                                <!--                                <div class="mt-1.5 sm:mt-0">-->
                                <!--                                    <p class="text-gray-500">Trained Painters</p>-->

                                <!--                                    <p class="font-medium">{{ summary.data[0].trained }}</p>-->
                                <!--                                </div>-->
                                <!--                            </div>-->
                                <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="h-4 w-4 text-indigo-700">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>


                                    <div class="mt-1.5 sm:mt-0">
                                        <p class="text-gray-500">Unique Painter Areas</p>

                                        <p class="font-medium">{{ formatNumber(summary.data[0].painter_areas) }}</p>
                                    </div>
                                </div>

                                <!--                            <div class="sm:inline-flex sm:shrink-0 sm:items-center sm:gap-2">-->
                                <!--                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 text-indigo-700">-->
                                <!--                                    <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />-->
                                <!--                                </svg>-->


                                <!--                                <div class="mt-1.5 sm:mt-0">-->
                                <!--                                    <p class="text-gray-500">Unique Training Areas</p>-->

                                <!--                                    <p class="font-medium">{{summary.data[0].trained_areas}}</p>-->
                                <!--                                </div>-->
                                <!--                            </div>-->
                            </div>
                        </div>
                    </a>

                </div>
            </div>
        </div>

    </div>
    <!-- <div class="flex items-center">

        <div class="w-full text-sm text-gray-500">
            <div class="w-full flex flex-col">
                <h2 class="font-semibold text-sm uppercase text-gray-500">
                    Messages Received
                </h2>
                <small class="text-sm text-gray-500">Last 7 Days</small>
            </div>
            <GChart class="w-full" type="ColumnChart" :data="chartData" :options="chartOptions" />

        </div>
    </div> -->


    <div v-if="summary.data" class="flex items-center mt-10">
        <div class="w-1/2 text-sm text-gray-500 p-4">

            <div class="w-full flex flex-col mb-3">
                <h2 class="font-semibold text-sm uppercase text-gray-500">
                    Platform Statistics
                </h2>
                <small class="text-sm text-gray-500">Data for the last 1 week</small>
            </div>

            <PlatformStats v-if="summary?.data?.datesData" :data="summary?.data?.datesData" />

            <!-- <table class="table-auto w-full">
                <thead class="text-xs font-semibold uppercase text-gray-100 bg-gray-700">
                    <tr>
                        <th class="p-2 text-left  whitespace-nowrap">District</th>
                        <th class="p-2 text-left  whitespace-nowrap">Painters Registered</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <tr v-for="district in summary.data.districtData" :key="district.district">
                        <td class="p-2 whitespace-nowrap">
                            <div class="text-left">
                                {{ district.district }}
                            </div>
                        </td>
                        <td class="p-2 whitespace-nowrap">
                            <div class="text-left">
                                {{ formatNumber(district.count) }}
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table> -->


        </div>
        <div class="w-1/2 text-sm text-gray-500 p-4">
            <div class="w-full flex flex-col mb-3">
                <h2 class="font-semibold text-sm uppercase text-gray-500">
                    Location Distribution
                </h2>
                <small class="text-sm text-gray-500">Number of Participating Painters by district</small>
            </div>

            <LocationDistribution :data="summary?.data?.districtData" />
        </div>

    </div>


</template>

<script>
import { isProxy, toRaw } from 'vue';
import { GChart } from 'vue-google-charts'
import LocationDistribution from './Partials/LocationDistribution.vue'
import PlatformStats from './Partials/PlatformStats.vue'

export default {
    components: {
        GChart,
        LocationDistribution,
        PlatformStats
    },
    data() {
        return {
            summary: {},
            dates: [],
            messages: [],
            validCodes: [],

            chartData: [],
            chartDistrictData: [],
            chartOptions: {
                chart: {
                    title: 'Campaign Performance',
                    subtitle: '',
                }
            }
        }
    },
    mounted() {
        this.getDashboardSummary();
    },
    methods: {
        async getDashboardSummary() {
            axios.get('/api/dashboard/summary')
                .then(response => {
                    this.summary = response.data;

                    //Form Chat Data
                    this.chartData = [
                        ['Date', 'Messages', 'Valid Codes', 'Registrations'],
                    ];
                    this.summary.data.datesData.forEach(element => {
                        this.chartData.push([element.dates, element.inmessages, element.valid, element.registrations]);
                    });

                    //Form District Data
                    this.chartDistrictData = [
                        ['District', 'Painters'],
                    ];
                    this.summary.data.districtData.forEach(element => {
                        this.chartDistrictData.push([element.district, element.count]);
                    });
                })
                .catch(error => {
                    console.log(error);
                });
        },
        //
        formatNumber(number) {
            return number.toLocaleString();
        },
    }

}
</script>

<style></style>

<script setup>
</script>
