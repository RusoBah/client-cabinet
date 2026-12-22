<script setup>
import { onMounted, ref } from 'vue';

import OrderItems from './components/OrderItems.vue';
import OrderStatus from './components/OrderStatus.vue';
import OrderInvoice from './components/OrderInvoice.vue';
import OrderPayer from './components/OrderPayer.vue';
import DemoSwitcher from './components/DemoSwitcher.vue';

import { useOrderDemo } from './composables/useOrderDemo';

const order = ref(null);
const loading = ref(true);
const error = ref('');

const {
    currentStatus,
    displayedOrder,
    changeStatus,
} = useOrderDemo(order);

async function loadOrder() {
    loading.value = true;
    error.value = '';

    try {
        const response = await fetch('/api/orders/853933', {
            headers: {
                Accept: 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        order.value = await response.json();
    } catch {
        error.value = 'Не удалось загрузить заявку.';
    } finally {
        loading.value = false;
    }
}

onMounted(loadOrder);
</script>

<template>
    <div class="cabinet">
        <header class="cabinet-header">
            <div class="container cabinet-header__content">
                <div class="cabinet-header__brand">
                    СнабПро
                </div>

                <span class="cabinet-header__section">
                    Кабинет покупателя
                </span>

                <div
                    v-if="order"
                    class="cabinet-header__user"
                >
                    {{ order.payer.name }}
                </div>
            </div>
        </header>

        <main class="container cabinet-main">
            <div
                v-if="loading"
                class="state-message"
                role="status"
            >
                Загружаем заявку…
            </div>

            <div
                v-else-if="error"
                class="state-message"
                role="alert"
            >
                <p>{{ error }}</p>

                <button
                    class="retry-button"
                    type="button"
                    @click="loadOrder"
                >
                    Повторить загрузку
                </button>
            </div>

            <template v-else-if="displayedOrder">
                <div class="page-heading">
                    <h1>
                        Заявка №{{ displayedOrder.number }}
                    </h1>

                    <DemoSwitcher
                        :current-status="currentStatus"
                        @change-status="changeStatus"
                    />
                </div>

                <div class="order-overview">
                    <OrderStatus
                        :status="displayedOrder.processingStatus"
                        :processed-count="displayedOrder.processedCount"
                        :total-count="displayedOrder.totalCount"
                    />

                    <OrderInvoice
                        :invoice="displayedOrder.invoice"
                        :status="displayedOrder.processingStatus"
                        :processed-count="displayedOrder.processedCount"
                    />
                </div>
                <!-- 
                    При изменении статуса Vue пересоздаст экземпляр OrderItems.
                    Например, покупатель выбрал фильтр «В подборе», а затем переключился на завершённую заявку. У завершённой заявки такого фильтра уже нет. Пересоздание компонента автоматически сбросит фильтр на «Все».
                -->
                <OrderItems
                    :key="displayedOrder.processingStatus"
                    :items="displayedOrder.items"
                    :currency="displayedOrder.currency"
                    :total-kopecks="displayedOrder.totalKopecks"
                    :status="displayedOrder.processingStatus"
                />

                <OrderPayer
                    :payer="displayedOrder.payer"
                />
            </template>
        </main>
    </div>
</template>

<style scoped>
.cabinet {
    min-height: 100vh;
    background: #f4f6f9;
    color: #1e293b;
    font-family: Arial, sans-serif;
}

.container {
    width: calc(100% - 48px);
    max-width: 1240px;
    margin-inline: auto;
}

.cabinet-header {
    background: #152238;
    color: #ffffff;
}

.cabinet-header__content {
    display: flex;
    align-items: center;
    gap: 36px;
    min-height: 70px;
}

.cabinet-header__brand {
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.7px;
}

.cabinet-header__section {
    font-size: 14px;
    color: #d7e1ef;
}

.cabinet-header__user {
    margin-left: auto;
    font-size: 14px;
    font-weight: 500;
}

.cabinet-main {
    padding: 32px 0 48px;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 24px;
}

.page-heading h1 {
    margin: 0;
    font-size: 30px;
    font-weight: 700;
    letter-spacing: -0.8px;
}

.order-overview {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
}

.state-message {
    padding: 40px;
    background: #ffffff;
    border-radius: 16px;
    text-align: center;
}

.retry-button {
    margin-top: 16px;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    background: #08775e;
    color: #ffffff;
    cursor: pointer;
}

@media (max-width: 950px) {
    .order-overview {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {
    .container {
        width: calc(100% - 32px);
    }

    .cabinet-header__content {
        min-height: 60px;
        gap: 16px;
    }

    .cabinet-header__brand {
        font-size: 21px;
    }

    .cabinet-header__section {
        display: none;
    }

    .cabinet-header__user {
        font-size: 12px;
        text-align: right;
    }

    .cabinet-main {
        padding: 22px 0;
    }

    .page-heading {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }

    .page-heading h1 {
        font-size: 25px;
    }
}
</style>