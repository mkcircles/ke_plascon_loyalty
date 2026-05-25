<script>
import { ref, onMounted } from "vue";

export default {
    name: 'Modal',
    emits: ['close', 'submit'],
    props: {

    },
    data() {
        return {
            user: {
                "name": "",
                "email": "",
                "role": "",
                "password": "",
            },

        }
    },
    methods: {
        close() {
            this.$emit('close');
        },
        onSubmit() {
            const new_user = {
                name: this.user.name,
                email: this.user.email,
                role: this.user.role,
                password: this.user.password,
            }
            this.$emit('submit', new_user);
        },
    },
    watch: {

    },
};
</script>

<template>
    <transition name="modal-fade">
        <div class="relative p-4 w-full max-w-2xl max-h-full rounded-lg">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="modal-backdrop">
                    <div class="modal" role="dialog" aria-labelledby="modalTitle" aria-describedby="modalDescription">
                        <header class="relative w-full" id="modalTitle">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Register New Platform User
                                </h3>
                                <button type="button" @click="close"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="default-modal">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>


                        </header>
                        <form @submit.prevent="onSubmit">
                            <section class="modal-body" id="modalDescription">
                                <slot name="body">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 mt-5 px-5">

                                        <label class="block">
                                            <span class="text-gray-700">User Name</span>
                                            <input
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                type="text" placeholder="Platform user Name" v-model="user.name" />
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Email Address</span>
                                            <input
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                type="email" placeholder="Enter Email" v-model="user.email" />
                                        </label>

                                        <label class="block">
                                            <span class="text-gray-700">User Category</span>
                                            <select
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                v-model="user.role">
                                                <option selected="selected" value="Staff">Staff</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Accounts">Accounts</option>
                                            </select>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Password</span>
                                            <input
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                type="password" autocomplete="" placeholder="Enter Password"
                                                v-model="user.password" />
                                        </label>

                                    </div>

                                </slot>
                            </section>

                            <footer class="modal-footer">
                                <slot name="footer">
                                    <button type="submit">Register User</button>
                                </slot>

                            </footer>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>

<style>
.modal-backdrop {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: rgba(0, 0, 0, 0.3);
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal {
    background: #FFFFFF;
    box-shadow: 2px 2px 20px 1px;
    overflow-x: auto;
    display: flex;
    flex-direction: column;
    width: 50%;
    border-radius: 10px;
}



.modal-fade-enter,
.modal-fade-leave-to {
    opacity: 0;
}

.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity .5s ease;
}
</style>
