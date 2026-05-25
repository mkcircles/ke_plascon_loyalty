<script>
 import { ref, onMounted } from "vue";

  export default {
    name: 'Modal',
    props: {
        products: {
        type: Array,
        required: true,
      },
    },
    data(){
        return {
            product: "",
            count: "",
        }
    },
    methods: {
      close() {
        this.$emit('close');
      },
      onSubmit () {
        const codeGen = {
            product_id: this.product,
            quantity: this.count,
        }
        this.$emit('submit', codeGen);
      },
    },
  };
</script>

<template>
  <transition name="modal-fade">
    <div class="modal-backdrop">
      <div class="modal"
        role="dialog"
        aria-labelledby="modalTitle"
        aria-describedby="modalDescription"
      >
        <header
          class="modal-header"
          id="modalTitle"
        >
          <slot name="header">
            Create New Campaign Product Codes
          </slot>
          <button
            type="button"
            class="btn-close"
            @click="close"
            aria-label="Close modal"
          >
            x
          </button>

        </header>
        <form @submit.prevent="onSubmit">
        <section
          class="modal-body"
          id="modalDescription"
        >
          <slot name="body">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 mt-5 px-5">

                <select v-model="product" required  class="block w-full px-5 py-1 border rounded bg-white shadow-lg placeholder-gray-400 text-gray-700 focus:ring focus:outline-non">
                    <option selected>Select Product</option>
                    <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name +" ["+product.liters+" Liters]" }}</option>
                </select>
				<input class="block w-full px-5 py-1 border rounded bg-white shadow-lg placeholder-gray-400 text-gray-700 focus:ring focus:outline-non"
            type="number" placeholder="Number of codes to generate"  v-model="count"/>

        </div>

          </slot>
        </section>

        <footer class="modal-footer">
          <slot name="footer">
            <button type="submit" >Generate Codes</button>
          </slot>

        </footer>
    </form>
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
  }

  .modal-header,
  .modal-footer {
    padding: 15px;
    display: flex;
  }

  .modal-header {
    position: relative;
    border-bottom: 1px solid #eeeeee;
    color: #4AAE9B;
    justify-content: space-between;
  }

  .modal-footer {
    border-top: 1px solid #eeeeee;
    flex-direction: column;
  }

  .modal-body {
    position: relative;
    padding: 20px 10px;
  }

  .btn-close {
    position: absolute;
    top: 0;
    right: 0;
    border: none;
    font-size: 20px;
    padding: 10px;
    cursor: pointer;
    font-weight: bold;
    color: #4AAE9B;
    background: transparent;
  }

  .btn-green {
    color: white;
    background: #4AAE9B;
    border: 1px solid #4AAE9B;
    border-radius: 2px;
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
