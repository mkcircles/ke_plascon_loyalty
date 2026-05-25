<template>
    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">
                        Events
                    </h2>
                    <small class="text-sm text-gray-500">Manage company events and attendance</small>
                </div>

                <div class="flex flex-col ">
                    <div class="flex flex-row justify-end py-4">
                        <button @click="showModal"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Create Event
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="">
                    <div class="overflow-x-auto">
                        <BaseTable :columns="columns">
                            <tr v-for="event in events" :key="event.id"
                                class="hover:bg-gray-50 transition duration-150">
                                <td class="p-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">
                                        {{ event.name }}
                                    </div>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">
                                        {{ event.venue }}
                                    </div>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">
                                        {{ formatDate(event.start_date) }}
                                    </div>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">
                                        {{ formatDate(event.end_date) }}
                                    </div>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium">
                                        {{ event.attendees_count }}
                                    </div>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <span :class="statusClass(event.status)">{{ event.status }}</span>
                                </td>
                                <td class="p-4 whitespace-nowrap text-right text-sm font-medium">
                                    <router-link :to="{ name: 'event-details', params: { id: event.id } }"
                                        class="text-blue-600 hover:text-blue-900 mr-4">
                                        View
                                    </router-link>
                                    <button v-if="!['ongoing', 'completed'].includes(event.status)"
                                        @click="deleteEvent(event.id)" class="text-red-600 hover:text-red-900">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="events.length === 0">
                                <td colspan="6" class="p-4 text-center text-gray-500">No events found.</td>
                            </tr>
                        </BaseTable>
                    </div>
                </div>
            </div>

            <div class="flex justify-center my-5">
                <ThePaginator :links="links" :currentPage="currentPage" :lastPage="lastPage" @pagechanged="getEvents" />
            </div>
        </div>

        <CreateEventModal v-if="isModalOpen" @close="closeModal" @submit="createEvent" />
    </section>
</template>

<script>
import axios from "axios";
import moment from "moment";
import BaseTable from "@/UI/BaseTable.vue";
import ThePaginator from "@/UI/ThePaginator.vue";
import CreateEventModal from "@/Modals/CreateEventModal.vue";

export default {
    components: {
        BaseTable,
        ThePaginator,
        CreateEventModal
    },
    data() {
        return {
            columns: [
                { name: "Name", key: "name" },
                { name: "Venue", key: "venue" },
                { name: "Start Date", key: "start_date" },
                { name: "End Date", key: "end_date" },
                { name: "Attendees", key: "attendees_count" },
                { name: "Status", key: "status" },
                { name: "Actions", key: "actions" },
            ],
            events: [],
            links: [],
            currentPage: 1,
            lastPage: 1,
            isModalOpen: false,
        };
    },
    created() {
        this.getEvents();
    },
    methods: {
        async getEvents(page = 1) {
            const query = '/api/events?page=' + page;
            try {
                const response = await axios.get(query, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.events = response.data.data.data;
                this.links = response.data.data.links;
                this.currentPage = response.data.data.current_page;
                this.lastPage = response.data.data.last_page;
            } catch (error) {
                //console.error("Error fetching events:", error);
            }
        },
        async createEvent(eventData) {
            try {
                await axios.post('/api/events', eventData, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.closeModal();
                this.getEvents();
            } catch (error) {
                //console.error("Error creating event:", error);
                //alert("Failed to create event. Please check inputs.");
            }
        },
        async deleteEvent(id) {
            if (!confirm("Are you sure you want to delete this event?")) return;
            try {
                await axios.delete(`/api/events/${id}`, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.getEvents(this.currentPage);
            } catch (error) {
                console.error("Error deleting event:", error);
                // alert("Failed to delete event.");
            }
        },
        showModal() {
            this.isModalOpen = true;
        },
        closeModal() {
            this.isModalOpen = false;
        },
        formatDate(date) {
            if (!date) return "";
            return moment(date).format("MMM Do YYYY, h:mm a");
        },
        statusClass(status) {
            switch (status) {
                case 'upcoming': return "bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 capitalize rounded";
                case 'ongoing': return "bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 capitalize rounded";
                case 'completed': return "bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 capitalize rounded";
                case 'cancelled': return "bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 capitalize rounded";
                default: return "bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 capitalize rounded";
            }
        }
    },
};
</script>
