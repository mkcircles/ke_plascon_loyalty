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
            sale:{
                "dealer_name": "",
                "dealer_id": "",
                "invoice_number": "",
                //"transaction_amount": "",
                "points_awarded": "",
                "awarded_by": "",
            },
            dealers: this.$props.dealers,
        }
    },
    methods: {
        close() {
            this.$emit('close');
        },
        onSubmit () {
            const newSale = {
                "dealer_id": this.getDealerIdByName(this.sale.dealer_name.split(' - ')[0]),
                "invoice_number": this.sale.invoice_number,
                //"transaction_amount": this.sale.transaction_amount,
                "points_awarded": this.sale.points_awarded
            }
            this.$emit('submit', newSale);
        },
        getDealerIdByName(dealerName) {
            const dealer = this.dealers.find(d => d.dealer_name === dealerName);
            return dealer ? dealer.id : null;
        },
    },
    computed: {
        sortedDealers() {
            return this.dealers.sort((a, b) => a.dealer_name.localeCompare(b.dealer_name));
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
                                    Register Sale Made to Dealer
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
                                                   type="text" placeholder="Select Dealer"  v-model="sale.dealer_name" list="dealers"/>
                                            <datalist id="dealers">
                                                <option v-for="dealer in sortedDealers" :key="dealer.id" :value="dealer.dealer_name+' - '+dealer.dealer_code"/>
                                            </datalist>
                                        </label>
                                        <label class="block">
                                            <span class="text-gray-700">Reference Invoice Number</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="text" placeholder="Reference Invoice Number"  v-model="sale.invoice_number"/>
                                        </label>
<!--                                        <label class="block">-->
<!--                                            <span class="text-gray-700">Transaction Amount</span>-->
<!--                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"-->
<!--                                                   type="number" placeholder="Transaction Amount"  v-model="sale.transaction_amount"/>-->
<!--                                        </label>-->
                                        <label class="block">
                                            <span class="text-gray-700">W/G, V/S, BU Buckets</span>
                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                   type="number" placeholder="Total number bought"  v-model="sale.points_awarded"/>
                                        </label>
<!--                                        <label class="block">-->
<!--                                            <span class="text-gray-700">Transaction Date</span>-->
<!--                                            <input class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"-->
<!--                                                   type="datetime-local" value="{{sale.transaction_date}}" placeholder="Transaction Date"  v-model="sale.transaction_date"/>-->
<!--                                        </label>-->

                                    </div>

                                </slot>
                            </section>

                            <footer class="modal-footer">
                                <slot name="footer">
                                    <button type="submit" >Award Dealer</button>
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
