import { defineStore } from 'pinia';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: JSON.parse(localStorage.getItem('erp_cart') || '[]'),
        customerId: null,
        paymentMethodId: null,
        discount: 0,
    }),

    getters: {
        itemCount: (state) => state.items.length,

        subtotal: (state) =>
            state.items.reduce((sum, item) => sum + item.quantity * item.unit_price, 0),

        total: (state) => {
            const sub = state.items.reduce((sum, item) => sum + item.quantity * item.unit_price, 0);
            return Math.max(sub - state.discount, 0);
        },
    },

    actions: {
        addItem(product) {
            const existing = this.items.find((i) => i.product_id === product.id);

            if (existing) {
                existing.quantity += 1;
            } else {
                this.items.push({
                    product_id: product.id,
                    name: product.name,
                    sku: product.sku,
                    unit_price: parseFloat(product.sale_price),
                    quantity: 1,
                    discount: 0,
                });
            }

            this.persist();
        },

        updateQuantity(productId, quantity) {
            const item = this.items.find((i) => i.product_id === productId);
            if (item) {
                item.quantity = Math.max(quantity, 0.001);
                this.persist();
            }
        },

        removeItem(productId) {
            this.items = this.items.filter((i) => i.product_id !== productId);
            this.persist();
        },

        clear() {
            this.items = [];
            this.customerId = null;
            this.paymentMethodId = null;
            this.discount = 0;
            localStorage.removeItem('erp_cart');
        },

        persist() {
            localStorage.setItem('erp_cart', JSON.stringify(this.items));
        },
    },
});
