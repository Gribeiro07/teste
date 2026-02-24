<template>
  <div class="flex h-[calc(100vh-8rem)] gap-6">
    <!-- Left: Products -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Search Bar -->
      <div class="relative mb-4">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
          <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
          </svg>
        </div>
        <input
          v-model="search"
          @keyup.enter="searchProducts"
          type="text"
          class="input-field pl-12 text-base py-3"
          placeholder="Buscar por nome, SKU ou codigo de barras..."
          ref="searchInput"
          autofocus
        />
        <div v-if="search" class="absolute inset-y-0 right-0 pr-3 flex items-center">
          <button @click="search = ''; searchProducts()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Product Grid -->
      <div class="flex-1 overflow-y-auto">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
          <button
            v-for="product in products"
            :key="product.id"
            @click="cart.addItem(product)"
            class="bg-white rounded-xl border border-slate-100 p-4 text-left hover:border-primary-300 hover:shadow-card-hover transition-all duration-200 cursor-pointer group"
          >
            <p class="font-semibold text-sm text-slate-800 truncate group-hover:text-primary-700 transition-colors">{{ product.name }}</p>
            <p class="text-xs text-slate-400 font-mono mt-0.5">{{ product.sku }}</p>
            <p class="text-lg font-bold text-primary-600 mt-2">{{ formatCurrency(product.sale_price) }}</p>
            <div class="flex items-center gap-1 mt-1">
              <div :class="['w-1.5 h-1.5 rounded-full', product.current_stock > product.min_stock ? 'bg-emerald-400' : 'bg-red-400']"></div>
              <p class="text-xs text-slate-400">{{ product.current_stock }} {{ product.unit }}</p>
            </div>
          </button>
        </div>
        <div v-if="!products.length" class="flex flex-col items-center justify-center py-20 text-slate-400">
          <svg class="w-16 h-16 mb-3 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
          </svg>
          <p class="text-sm">Busque por produtos para adicionar ao carrinho</p>
        </div>
      </div>
    </div>

    <!-- Right: Cart -->
    <div class="w-96 bg-white rounded-2xl border border-slate-100 shadow-card flex flex-col shrink-0">
      <!-- Cart Header -->
      <div class="p-5 border-b border-slate-100">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-primary-50 flex items-center justify-center">
              <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
              </svg>
            </div>
            <div>
              <h2 class="font-semibold text-slate-800">Carrinho</h2>
              <p class="text-xs text-slate-400">{{ cart.itemCount }} ite{{ cart.itemCount === 1 ? 'm' : 'ns' }}</p>
            </div>
          </div>
          <button v-if="cart.itemCount" @click="cart.clear()" class="text-xs text-slate-400 hover:text-red-500 transition-colors">Limpar</button>
        </div>
      </div>

      <!-- Cart Items -->
      <div class="flex-1 overflow-y-auto p-4 space-y-3">
        <div v-if="!cart.itemCount" class="flex flex-col items-center justify-center py-12 text-slate-400">
          <svg class="w-12 h-12 mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
          </svg>
          <p class="text-sm">Carrinho vazio</p>
        </div>

        <div
          v-for="item in cart.items"
          :key="item.product_id"
          class="bg-slate-50 rounded-xl p-3"
        >
          <div class="flex items-start justify-between mb-2">
            <div class="flex-1 min-w-0">
              <p class="font-medium text-sm text-slate-800 truncate">{{ item.name }}</p>
              <p class="text-xs text-slate-400">{{ formatCurrency(item.unit_price) }} un.</p>
            </div>
            <button @click="cart.removeItem(item.product_id)" class="p-1 rounded-lg text-slate-300 hover:text-red-500 hover:bg-red-50 transition-colors shrink-0">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-1">
              <button @click="cart.updateQuantity(item.product_id, item.quantity - 1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:border-red-300 hover:text-red-500 transition-colors text-sm">-</button>
              <input
                :value="item.quantity"
                @change="cart.updateQuantity(item.product_id, Number($event.target.value))"
                type="number"
                min="0.001"
                step="1"
                class="w-14 text-center text-sm font-medium bg-white border border-slate-200 rounded-lg py-1 focus:ring-2 focus:ring-primary-100 focus:border-primary-400"
              />
              <button @click="cart.updateQuantity(item.product_id, item.quantity + 1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:border-emerald-300 hover:text-emerald-500 transition-colors text-sm">+</button>
            </div>
            <span class="font-semibold text-sm text-slate-800">{{ formatCurrency(item.unit_price * item.quantity) }}</span>
          </div>
        </div>
      </div>

      <!-- Cart Footer -->
      <div class="border-t border-slate-100 p-5 space-y-3">
        <div class="flex justify-between text-sm text-slate-500">
          <span>Subtotal</span>
          <span class="font-medium text-slate-700">{{ formatCurrency(cart.subtotal) }}</span>
        </div>
        <div class="flex justify-between items-center text-sm">
          <span class="text-slate-500">Desconto</span>
          <div class="relative">
            <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-xs text-slate-400">R$</span>
            <input v-model.number="cart.discount" type="number" min="0" step="0.01" class="w-24 text-right text-sm bg-slate-50 border border-slate-200 rounded-lg py-1.5 pl-8 pr-2 focus:ring-2 focus:ring-primary-100 focus:border-primary-400" />
          </div>
        </div>
        <div class="flex justify-between items-center pt-3 border-t border-slate-200">
          <span class="text-lg font-bold text-slate-800">Total</span>
          <span class="text-2xl font-bold text-primary-600">{{ formatCurrency(cart.total) }}</span>
        </div>
        <button
          @click="showPayment = true"
          :disabled="!cart.itemCount"
          class="btn-success w-full text-base py-3.5"
        >
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
          </svg>
          Finalizar Venda
        </button>
      </div>
    </div>

    <!-- Payment Modal -->
    <teleport to="body">
      <div v-if="showPayment" class="modal-overlay" @click.self="showPayment = false">
        <div class="modal-content p-6" @click.stop>
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
              <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-slate-900">Pagamento</h3>
              <p class="text-sm text-slate-500">Selecione a forma de pagamento</p>
            </div>
          </div>

          <div class="space-y-4">
            <div>
              <label class="input-label">Forma de Pagamento</label>
              <select v-model="cart.paymentMethodId" class="input-field">
                <option :value="null">Selecione...</option>
                <option v-for="pm in paymentMethods" :key="pm.id" :value="pm.id">{{ pm.name }}</option>
              </select>
            </div>

            <div class="py-4 text-center bg-slate-50 rounded-xl">
              <p class="text-sm text-slate-500 mb-1">Total a pagar</p>
              <p class="text-3xl font-bold text-primary-600">{{ formatCurrency(cart.total) }}</p>
            </div>

            <div class="flex gap-3 pt-2">
              <button @click="showPayment = false" class="btn-secondary flex-1">Voltar</button>
              <button @click="finalizeSale" :disabled="!cart.paymentMethodId || processing" class="btn-success flex-1">
                <svg v-if="processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ processing ? 'Processando...' : 'Confirmar Venda' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </teleport>

    <!-- Success Toast -->
    <teleport to="body">
      <transition name="toast">
        <div v-if="showSuccess" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-emerald-600 text-white px-5 py-3.5 rounded-xl shadow-lg">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="font-medium">Venda realizada com sucesso!</span>
        </div>
      </transition>
    </teleport>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useCartStore } from '@/stores/cart';
import api from '@/composables/useApi';

const cart = useCartStore();
const search = ref('');
const products = ref([]);
const paymentMethods = ref([]);
const showPayment = ref(false);
const processing = ref(false);
const showSuccess = ref(false);
const searchInput = ref(null);

function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value || 0);
}

async function searchProducts() {
    try {
        const { data } = await api.get('/products', {
            params: { search: search.value, per_page: 50 },
        });
        products.value = data.data;
    } catch {
        products.value = [];
    }
}

async function finalizeSale() {
    processing.value = true;

    try {
        await api.post('/sales', {
            customer_id: cart.customerId,
            payment_method_id: cart.paymentMethodId,
            discount: cart.discount,
            items: cart.items.map((i) => ({
                product_id: i.product_id,
                quantity: i.quantity,
                unit_price: i.unit_price,
                discount: i.discount || 0,
            })),
        });

        cart.clear();
        showPayment.value = false;
        search.value = '';

        showSuccess.value = true;
        setTimeout(() => { showSuccess.value = false; }, 3000);

        await searchProducts();
    } catch (err) {
        alert(err.response?.data?.message || 'Erro ao finalizar venda.');
    } finally {
        processing.value = false;
    }
}

onMounted(async () => {
    await searchProducts();
    searchInput.value?.focus();
});
</script>

<style scoped>
.toast-enter-active { animation: toastIn 0.3s ease-out; }
.toast-leave-active { animation: toastOut 0.3s ease-in; }
@keyframes toastIn { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
@keyframes toastOut { from { opacity: 1; transform: translateY(0); } to { opacity: 0; transform: translateY(16px); } }
</style>
