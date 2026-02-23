<template>
  <div class="flex h-[calc(100vh-7rem)] gap-4">
    <!-- Busca e Produtos -->
    <div class="flex-1 flex flex-col">
      <div class="mb-4">
        <input
          v-model="search"
          @keyup.enter="searchProducts"
          type="text"
          class="input-field text-lg"
          placeholder="Buscar por nome, SKU ou codigo de barras..."
          ref="searchInput"
          autofocus
        />
      </div>

      <div class="flex-1 overflow-y-auto grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
        <button
          v-for="product in products"
          :key="product.id"
          @click="cart.addItem(product)"
          class="card p-3 text-left hover:border-primary-400 hover:shadow-md transition-all cursor-pointer"
        >
          <p class="font-medium text-sm truncate">{{ product.name }}</p>
          <p class="text-xs text-gray-500">{{ product.sku }}</p>
          <p class="text-lg font-bold text-primary-600 mt-1">{{ formatCurrency(product.sale_price) }}</p>
          <p class="text-xs text-gray-400">Estoque: {{ product.current_stock }} {{ product.unit }}</p>
        </button>
      </div>
    </div>

    <!-- Carrinho -->
    <div class="w-96 bg-white border border-gray-200 rounded-xl flex flex-col">
      <div class="p-4 border-b border-gray-200">
        <h2 class="font-bold text-lg">Carrinho ({{ cart.itemCount }})</h2>
      </div>

      <div class="flex-1 overflow-y-auto p-4 space-y-3">
        <div
          v-for="item in cart.items"
          :key="item.product_id"
          class="flex justify-between items-center text-sm border-b pb-2"
        >
          <div class="flex-1">
            <p class="font-medium">{{ item.name }}</p>
            <div class="flex items-center gap-2 mt-1">
              <button @click="cart.updateQuantity(item.product_id, item.quantity - 1)" class="text-gray-400 hover:text-red-500">-</button>
              <input
                :value="item.quantity"
                @change="cart.updateQuantity(item.product_id, Number($event.target.value))"
                type="number"
                min="0.001"
                step="1"
                class="w-16 text-center input-field py-1"
              />
              <button @click="cart.updateQuantity(item.product_id, item.quantity + 1)" class="text-gray-400 hover:text-green-500">+</button>
            </div>
          </div>
          <div class="text-right">
            <p class="font-medium">{{ formatCurrency(item.unit_price * item.quantity) }}</p>
            <button @click="cart.removeItem(item.product_id)" class="text-xs text-red-500">Remover</button>
          </div>
        </div>
      </div>

      <div class="p-4 border-t border-gray-200 space-y-3">
        <div class="flex justify-between text-sm">
          <span>Subtotal</span>
          <span>{{ formatCurrency(cart.subtotal) }}</span>
        </div>
        <div class="flex justify-between items-center text-sm">
          <span>Desconto</span>
          <input v-model.number="cart.discount" type="number" min="0" step="0.01" class="input-field w-24 py-1 text-right" />
        </div>
        <div class="flex justify-between text-lg font-bold border-t pt-2">
          <span>Total</span>
          <span class="text-primary-600">{{ formatCurrency(cart.total) }}</span>
        </div>
        <button
          @click="showPayment = true"
          :disabled="!cart.itemCount"
          class="btn-primary w-full text-lg py-3"
        >
          Finalizar Venda
        </button>
      </div>
    </div>

    <!-- Modal de Pagamento -->
    <div v-if="showPayment" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold mb-4">Pagamento</h3>

        <div class="space-y-3">
          <div>
            <label class="block text-sm font-medium mb-1">Forma de Pagamento</label>
            <select v-model="cart.paymentMethodId" class="input-field">
              <option :value="null">Selecione...</option>
              <option v-for="pm in paymentMethods" :key="pm.id" :value="pm.id">{{ pm.name }}</option>
            </select>
          </div>

          <div class="text-2xl font-bold text-center py-4">
            {{ formatCurrency(cart.total) }}
          </div>

          <div class="flex gap-3">
            <button @click="showPayment = false" class="btn-secondary flex-1">Voltar</button>
            <button @click="finalizeSale" :disabled="!cart.paymentMethodId || processing" class="btn-primary flex-1">
              {{ processing ? 'Processando...' : 'Confirmar' }}
            </button>
          </div>
        </div>
      </div>
    </div>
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
const searchInput = ref(null);

function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value || 0);
}

async function searchProducts() {
    const { data } = await api.get('/products', {
        params: { search: search.value, per_page: 50 },
    });
    products.value = data.data;
}

async function loadPaymentMethods() {
    // Load from a simple endpoint or use defaults
    try {
        const { data } = await api.get('/products', { params: { per_page: 50 } });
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

        alert('Venda realizada com sucesso!');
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
