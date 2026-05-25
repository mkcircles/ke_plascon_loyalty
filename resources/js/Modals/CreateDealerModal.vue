<script>
import { ref, onMounted } from "vue";

export default {
    name: 'Modal',
    props: {
        dealers: {
            type: Array,
            required: true,
        },
    },
    data(){
        return {
            dealer:{
                "dealer_code": "",
                "dealer_name": "",
                "dealer_location": "",
                "dealer_district": "",
                "dealer_phone": "",
                "dealer_email": "",
                "status": "",
                "category": "",
                "parent_dealer": "",
            },
            is_subdealer: false,
            dealersList: [],
        }
    },
    methods: {
        close() {
            this.$emit('close');
        },
        onSubmit () {
            const dealer = {
                dealer_code: this.dealer.dealer_code,
                dealer_name: this.dealer.dealer_name,
                dealer_location: this.dealer.dealer_location,
                dealer_district: this.dealer.dealer_district,
                dealer_phone: this.dealer.dealer_phone,
                dealer_email: this.dealer.dealer_email,
                status: this.dealer.status,
                category: this.dealer.category,
                parent_dealer: this.dealer.parent_dealer,
            }
            this.$emit('submit', dealer);
        },
    },
    watch: {
        'dealer.category': function (val) {
            if (val === 'sub-dealer') {
                this.is_subdealer = true;
            } else {
                this.is_subdealer = false;
            }
        }
    },
};
</script>

<template>
    <transition name="modal-fade">
        <div class="relative p-4 w-full max-w-2xl max-h-full rounded-lg">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="modal-backdrop">
                    <div class="modal"
                         role="dialog"
                         aria-labelledby="modalTitle"
                         aria-describedby="modalDescription"
                    >
                        <header
                            class="relative w-full"
                            id="modalTitle"
                        >
                            <!-- Modal header -->
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Register New Dealer
                                </h3>
                                <button type="button" @click="close" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="default-modal">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>


                        </header>
                        <form @submit.prevent="onSubmit">
                            <section
                                class="modal-body"
                                id="modalDescription"
                            >
                                <slot name="body">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 mt-5 px-5">

                                        <label class="block">
                                            <span class="text-gray-700">Dealer Name</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="text" placeholder="Dealer Name"  v-model="dealer.dealer_name"/>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Dealer Code</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="text" placeholder="Enter Unique Dealer Code"  v-model="dealer.dealer_code"/>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Dealer Location</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="text" placeholder="Dealer Location"  v-model="dealer.dealer_location"/>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Dealer District</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="text" placeholder="Dealer District"  v-model="dealer.dealer_district"/>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Dealer Phone</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="tel" placeholder="Dealer Phone"  v-model="dealer.dealer_phone"/>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Dealer Email</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="email" placeholder="Dealer Email"  v-model="dealer.dealer_email"/>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Dealer Status</span>
                                            <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    v-model="dealer.status">
                                                <option selected="selected" value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Dealer Category</span>
                                            <select onchange="this.dealerCategory" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    v-model="dealer.category">
                                                <option value="dealer">Dealer</option>
                                                <option value="sub-dealer">Sub Dealer</option>
                                            </select>
                                        </label>
                                        <label class="block" v-if="is_subdealer">
                                            <span class="text-gray-700">Parent Dealer</span>
                                            <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                    v-model="dealer.parent_dealer">
                                                <option value="0">Select parent Dealer</option>
                                                <option v-for="dealer in dealers" :key="dealer.id" :value="dealer.id">{{ dealer.dealer_name }}</option>
                                            </select>
                                        </label>


                                    </div>

                                </slot>
                            </section>

                            <footer class="modal-footer">
                                <slot name="footer">
                                    <button type="submit" >Register Dealer</button>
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
