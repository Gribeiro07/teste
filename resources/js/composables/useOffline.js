import { ref, onMounted, onUnmounted } from 'vue';

/**
 * Composable para detectar estado online/offline e gerenciar
 * fila de vendas offline via IndexedDB.
 */
export function useOffline() {
    const isOnline = ref(navigator.onLine);
    const pendingSales = ref(0);

    function updateOnlineStatus() {
        isOnline.value = navigator.onLine;
        if (isOnline.value) {
            syncPendingSales();
        }
    }

    onMounted(() => {
        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        loadPendingCount();
    });

    onUnmounted(() => {
        window.removeEventListener('online', updateOnlineStatus);
        window.removeEventListener('offline', updateOnlineStatus);
    });

    // --- IndexedDB helpers for offline sale queue ---

    function openDb() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open('erp_offline', 1);
            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                if (!db.objectStoreNames.contains('pending_sales')) {
                    db.createObjectStore('pending_sales', { keyPath: 'id', autoIncrement: true });
                }
            };
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    async function saveSaleOffline(saleData) {
        const db = await openDb();
        return new Promise((resolve, reject) => {
            const tx = db.transaction('pending_sales', 'readwrite');
            const store = tx.objectStore('pending_sales');
            const request = store.add({ ...saleData, timestamp: Date.now() });
            request.onsuccess = () => {
                pendingSales.value++;
                resolve(request.result);
            };
            request.onerror = () => reject(request.error);
        });
    }

    async function loadPendingCount() {
        try {
            const db = await openDb();
            const tx = db.transaction('pending_sales', 'readonly');
            const store = tx.objectStore('pending_sales');
            const request = store.count();
            request.onsuccess = () => {
                pendingSales.value = request.result;
            };
        } catch {
            pendingSales.value = 0;
        }
    }

    async function syncPendingSales() {
        try {
            const db = await openDb();
            const tx = db.transaction('pending_sales', 'readonly');
            const store = tx.objectStore('pending_sales');
            const request = store.getAll();

            request.onsuccess = async () => {
                const sales = request.result;
                for (const sale of sales) {
                    try {
                        const { id, timestamp, ...saleData } = sale;
                        const response = await fetch('/api/sales', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Authorization': `Bearer ${localStorage.getItem('erp_token')}`,
                            },
                            body: JSON.stringify(saleData),
                        });

                        if (response.ok) {
                            // Remove from IndexedDB
                            const deleteTx = db.transaction('pending_sales', 'readwrite');
                            deleteTx.objectStore('pending_sales').delete(id);
                            pendingSales.value = Math.max(0, pendingSales.value - 1);
                        }
                    } catch {
                        // Will retry on next sync
                        break;
                    }
                }
            };
        } catch {
            // IndexedDB not available
        }
    }

    return {
        isOnline,
        pendingSales,
        saveSaleOffline,
        syncPendingSales,
    };
}
