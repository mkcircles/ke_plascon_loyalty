<template>

    <section class="">
        <div class="flex flex-col">
            <div class="flex flex-row justify-between py-4">
                <div class="flex flex-col">
                    <h2 class="font-semibold text-sm uppercase text-gray-500">Application Administrators</h2>
                    <small class="text-sm text-gray-500">Registered System Users</small>
                </div>
                <div class="flex flex-col">
                    <button @click="showModal" v-if="isAdmin"
                        class="bg-blue-500 hover:bg-blue-700 text-xs uppercase text-white font-bold py-1 px-4 mt-3 rounded">
                        Create User
                    </button>
                    <span v-if="isAdmin">
                        <CreateUserModal v-if="isModalOpen" @close="closeModal" @submit="createUser" />
                    </span>
                </div>
            </div>

            <!-- Table -->
            <div class=" bg-white shadow-lg ">

                <div v-if="message"
                    class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md"
                    role="alert">
                    <div class="flex">
                        <div class="py-1"><svg class="fill-current h-6 w-6 text-teal-500 mr-4"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path
                                    d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z" />
                            </svg></div>
                        <div>
                            <p class="font-bold">Success</p>
                            <p class="text-sm">{{ message }}</p>
                        </div>
                    </div>
                </div>

                <div v-if="errors" class="bg-orange-100 border-l-4 border-orange-500 text-orange-700 p-4" role="alert">
                    <p class="font-bold">Be Warned</p>
                    <p>{{ errors }}.</p>
                </div>
                <div class="">
                    <div class="overflow-x-auto">
                        <BaseTable :columns="columns">
                            <tr v-for="user in users" :key="user.id">
                                <td class="p-2 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="font-medium ml-3 text-gray-800">{{ user.name }}</div>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left">{{ user.email }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left capitalize font-medium text-green-500">{{ user.role }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-left ">{{ changeDateFormat(user.created_at) }}</div>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    <div class="text-sm text-center">
                                        <a href="#" @click="resetUserPassword(user.email)"
                                            class="text-blue-500 mx-3 hover:text-blue-600">Reset Password</a>
                                        <a href="#" @click="deleteUser(user.id)"
                                            class="text-red-500 mx-3 hover:text-red-600">Delete</a>
                                    </div>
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
import CreateUserModal from "../Modals/CreateUserModal.vue";

let users = ref("");
let message = ref("");
let errors = ref("");

export default {
    name: "Users",
    components: {
        BaseTable,
        ThePaginator,
        CreateUserModal
    },
    data() {
        return {
            columns: [
                { name: "Name", field: "name" },
                { name: "Email", field: "email" },
                { name: "Role", field: "role" },
                { name: "Created At", field: "created_at" },
                { name: "Action", field: "action" },
            ],
            users: users,
            message: "",
            errors: "",
            links: [],
            currentPage: 1,
            lastPage: 1,
            isModalOpen: false,
            isAdmin: false,

        };
    },
    created() {
        this.getUsers();
        this.isAdmin = localStorage.getItem("roles") === "admin";
    },
    methods: {
        //Create user
        async createUser(new_user) {
            try {
                await axios.post("/api/users", new_user, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.message = "User registered successfully";
                this.closeUserModal();
                this.getUsers();
            } catch (error) {
                console.error(error);
                this.errors = error.response?.data?.message || "An error occurred";
            }
        },
        async getUsers(page = 1) {
            try {
                const response = await axios.get("/api/users?page=" + page, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.users = response.data.data.data;
                this.links = response.data.data.links;
                this.currentPage = response.data.data.current_page;
                this.lastPage = response.data.data.last_page;
            } catch (error) {
                console.error("Error fetching users:", error);
            }
        },
        changeDateFormat(date) {
            var momentDate = moment(date)
            return momentDate.format("YYYY-MM-DD hh:mm:ss");
        },
        async resetUserPassword(email) {
            if (!confirm("Are you sure you want to reset this user's password?")) return;
            try {
                const response = await axios.post("/api/users/reset-password", { email: email }, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    }
                });
                this.message = response.data.message;
            } catch (error) {
                console.error(error);
                this.errors = error.response?.data?.message || "Failed to reset password";
            }
        },
        async deleteUser(id) {
            if (!confirm("Are you sure you want to delete this user?")) return;
            try {
                const response = await axios.delete("/api/users/" + id, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                this.message = response.data.message;
                this.getUsers(this.currentPage);
            } catch (error) {
                console.error(error);
                this.errors = error.response?.data?.message || "Failed to delete user";
            }
        },
        showMore(page) {
            this.getUsers(page);
        },
        showModal() {
            this.isModalOpen = true;
        },
        closeUserModal() {
            this.isModalOpen = false;
        },
    },



};
</script>

<style></style>
