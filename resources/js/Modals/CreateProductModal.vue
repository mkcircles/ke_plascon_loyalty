<script>
 import { ref, onMounted } from "vue";

  export default {
    name: 'Modal',
    data(){
        return {
            name: "",
            description: "",
            liters: "",
            code: "",
            points: "",
            codeExistsError: "",
        }
    },
    methods: {
      close() {
        this.$emit('close');
      },
      onSubmit () {
        const product = {
            name: this.name,
            description: this.description,
            code: this.code,
            liters: this.liters,
            points: this.points,
        }
        this.$emit('submit', product);

      },
      CheckCode: function () {
        const code = 'KP'+this.code;
        var self = this;
        if (code.length == 4) {
            axios.get('/api/products/check-code/' + code,{
                headers: {
                         Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
            })
            .then(function (response) {
                console.log(response);
            })
            .catch(function (error) {
                console.log(error.response.data.message);
                self.codeExistsError = error.response.data.message;
            });
        }else{
            return;
        }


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
            Create New Campaign Product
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
            <div class="grid grid-cols-1 gap-5 md:grid-cols-1 mt-5 px-5">
				<input required class="block w-full px-5 py-1 border rounded bg-white shadow-lg placeholder-gray-400 text-gray-700 focus:ring focus:outline-non"
            type="text" v-model="name" placeholder="Product Name*" />
            </div>
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3 mt-5 px-5">
				<input required class="block w-full px-5 py-1 border rounded bg-white shadow-lg placeholder-gray-400 text-gray-700 focus:ring focus:outline-non"
            type="text" placeholder="Product Code" v-model="code" @change="codeExistsError=''" @focusout="CheckCode" />
				<input required class="block w-full px-5 py-1 border rounded bg-white shadow-lg placeholder-gray-400 text-gray-700 focus:ring focus:outline-non"
            type="number" placeholder="Reward in Ugx"  v-model="points"/>
				<input class="block w-full px-5 py-1 border rounded bg-white shadow-lg placeholder-gray-400 text-gray-700 focus:ring focus:outline-non"
            type="number" required placeholder="Litres" v-model="liters" />
        </div>
            <span v-if="codeExistsError" class="text-red-500 px-5 text-sm">{{codeExistsError}}</span>
				<div class="my-4 px-5">
					<textarea required placeholder="product description*"  v-model="description" class="block h-16 w-full px-5 py-1 border rounded bg-white shadow-lg placeholder-gray-400 text-gray-700 focus:ring focus:outline-non"></textarea>
				</div>
          </slot>
        </section>

        <footer class="modal-footer">
          <slot name="footer">
            <button type="submit" >Create Product</button>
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
