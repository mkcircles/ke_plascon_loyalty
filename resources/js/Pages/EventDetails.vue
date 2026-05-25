<template>
    <section class="max-w-6xl mx-auto p-6">
        <!-- Event Info Card -->
        <div class="bg-white p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ event.name }}</h1>
                    <p class="text-gray-500 flex items-center mt-2">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ event.venue }}
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <button v-if="event.status === 'upcoming'" @click="updateStatus('ongoing')"
                        class="px-3 py-1 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Start Event
                    </button>
                    <button v-if="event.status === 'ongoing'" @click="updateStatus('completed')"
                        class="px-3 py-1 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Complete Event
                    </button>
                    <button v-if="event.status === 'upcoming'" @click="updateStatus('cancelled')"
                        class="px-3 py-1 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Cancel Event
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                <div class="flex items-center">
                    <span class="font-semibold w-24">Starts:</span>
                    <span>{{ formatDate(event.start_date) }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-semibold w-24">Ends:</span>
                    <span>{{ formatDate(event.end_date) }}</span>
                </div>
                <div class="flex justify-end">
                    <span class="font-semibold w-24">Status:</span>
                    <span :class="statusClass(event.status)"
                        class="px-3 py-1 rounded-full text-sm font-semibold capitalize">
                        {{ event.status }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Attendance Management -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                <div class="flex items-center justify-between w-full md:w-auto mb-4 md:mb-0">
                    <h2 class="text-xl font-bold text-gray-800 mr-4">Attendees</h2>
                    <button @click="downloadReport"
                        class="flex items-center px-3 py-2 text-green-600 text-xs font-medium rounded-lg hover:bg-green-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download Report
                    </button>
                </div>

                <!-- Search Customer -->
                <div class="relative w-full md:w-96" v-if="!['completed', 'cancelled'].includes(event.status)">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="text"
                        class="pl-10 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2 border"
                        placeholder="Search customer to add..." v-model="searchQuery" @input="debounceSearch" />

                    <!-- Search Results Dropdown -->
                    <div v-if="searchResults.length > 0"
                        class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm">
                        <div v-for="customer in searchResults" :key="customer.id"
                            class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-blue-50"
                            @click="addAttendee(customer)">
                            <div class="flex items-center">
                                <span class="font-normal block truncate">
                                    {{ customer.name }} ({{ customer.msisdn }})
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendees List -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Phone</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Location</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="attendee in event.attendees" :key="attendee.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ attendee.name
                            }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ attendee.msisdn }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ attendee.location }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="attendanceStatusClass(attendee.pivot.status)"
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full capitalize">
                                    {{ attendee.pivot.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div v-if="!['completed', 'cancelled'].includes(event.status)">
                                    <button v-if="attendee.pivot.status === 'registered'"
                                        @click="markAttendance(attendee.id, 'attended')"
                                        class="text-green-600 hover:text-green-900 font-medium mr-3">
                                        Mark Present
                                    </button>
                                    <button v-if="attendee.pivot.status === 'attended'"
                                        @click="markAttendance(attendee.id, 'registered')"
                                        class="text-yellow-600 hover:text-yellow-900 font-medium mr-3">
                                        Undo
                                    </button>
                                    <button @click="markAttendance(attendee.id, 'cancelled')"
                                        class="text-red-600 hover:text-red-900 font-medium">
                                        Remove
                                    </button>
                                </div>
                                <span v-else class="text-gray-400 text-xs italic">Closed</span>
                            </td>
                        </tr>
                        <tr v-if="!event.attendees || event.attendees.length === 0">
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 text-sm">No attendees yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</template>

<script>
import axios from "axios";
import moment from "moment";
import { useRoute } from 'vue-router';
import debounce from 'lodash/debounce';

export default {
    data() {
        return {
            event: {
                attendees: []
            },
            searchQuery: "",
            searchResults: [],
        };
    },
    created() {
        this.fetchEvent();
        this.debounceSearch = debounce(this.searchCustomers, 300);
    },
    methods: {
        async fetchEvent() {
            const id = this.$route.params.id;
            try {
                const response = await axios.get(`/api/events/${id}`, {
                    headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
                });
                this.event = response.data.data;
            } catch (error) {
                console.error("Error fetching event:", error);
            }
        },
        async searchCustomers() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            try {
                const response = await axios.post('/api/events/search-customers', { query: this.searchQuery }, {
                    headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
                });
                this.searchResults = response.data.data;
            } catch (error) {
                console.error("Error searching customers:", error);
            }
        },
        async addAttendee(customer) {
            this.searchQuery = "";
            this.searchResults = [];
            await this.markAttendance(customer.id, 'registered');
        },
        async markAttendance(customerId, status) {
            try {
                const response = await axios.post(`/api/events/${this.event.id}/attendance`,
                    { customer_id: customerId, status: status },
                    { headers: { Authorization: `Bearer ${localStorage.getItem("token")}` } }
                );
                this.event = response.data.data; // Helper returns updated event with attendees
                // alert(response.data.message);
            } catch (error) {
                console.error("Error updating attendance:", error);
                alert("Failed to update attendance.");
            }
        },
        formatDate(date) {
            if (!date) return "";
            return moment(date).format("MMM Do YYYY, h:mm a");
        },
        statusClass(status) {
            switch (status) {
                case 'upcoming': return "text-blue-800";
                case 'ongoing': return "text-green-800";
                case 'completed': return "text-gray-800";
                case 'cancelled': return "text-red-800";
                default: return "text-gray-800";
            }
        },
        attendanceStatusClass(status) {
            switch (status) {
                case 'registered': return "bg-blue-100 text-blue-800";
                case 'attended': return "bg-green-100 text-green-800";
                case 'cancelled': return "bg-red-100 text-red-800";
                default: return "bg-gray-100 text-gray-800";
            }
        },
        async updateStatus(newStatus) {
            if (!confirm('Are you sure you want to change the event status?')) return;

            try {
                const response = await axios.put(`/api/events/${this.event.id}`, { status: newStatus }, {
                    headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
                });
                this.event = response.data.data;
                // alert('Event status updated.');
            } catch (error) {
                console.error("Error updating status:", error);
                alert("Failed to update status.");
            }
        },
        async downloadReport() {
            try {
                const response = await axios.get(`/api/events/${this.event.id}/attendance-report`, {
                    headers: { Authorization: `Bearer ${localStorage.getItem("token")}` },
                    responseType: 'blob',
                });

                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `attendance-report-${this.event.id}.csv`);
                document.body.appendChild(link);
                link.click();
                link.remove();
            } catch (error) {
                console.error("Error downloading report:", error);
                alert("Failed to download report.");
            }
        }
    }
};
</script>
