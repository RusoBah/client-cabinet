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

const { currentStatus, displayedOrder, changeStatus } = useOrderDemo(order);

async function loadOrder() {
    loading.value = true;
    error.value = '';

    try {
        const url = document.querySelector('#app').dataset.orderUrl || '/api/orders/853933';
        const response = await fetch(url, {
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
                    <svg
                        aria-hidden="true"
                        width="29"
                        height="29"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path
                            d="M2 7l10-5 10 5-10 5z M2 12l10 5 10-5 M2 17l10 5 10-5"
                        />
                    </svg>
                    СнабПро
                </div>

                <span class="cabinet-header__section">
                    Кабинет покупателя
                </span>

                <a v-if="order" href="#payer" class="cabinet-header__user"
                    ><svg
                        aria-hidden="true"
                        width="17"
                        height="17"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path
                            d="M4 22V3h11v19 M15 10h5v12 M8 7h3 M8 11h3 M8 15h3 M2 22h20"
                        />
                    </svg>
                    {{ order.payer.name }}</a
                >
            </div>
        </header>

        <main class="container cabinet-main">
            <div v-if="loading" class="state-message" role="status">
                Загружаем заявку…
            </div>

            <div v-else-if="error" class="state-message" role="alert">
                <p>{{ error }}</p>

                <button class="retry-button" type="button" @click="loadOrder">
                    Повторить загрузку
                </button>
            </div>

            <template v-else-if="displayedOrder">
                <div class="page-heading">
                    <h1>Заявка №{{ displayedOrder.number }}</h1>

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

                <OrderItems
                    :key="displayedOrder.processingStatus"
                    :items="displayedOrder.items"
                    :currency="displayedOrder.currency"
                    :total-kopecks="displayedOrder.totalKopecks"
                    :status="displayedOrder.processingStatus"
                />

                <OrderPayer :payer="displayedOrder.payer" />
            </template>
        </main>
    </div>
</template>

<style scoped>
.cabinet {
    min-height: 100vh;
    background: #f4f6fa;
    color: var(--ink);
    font:
        14px/1.55 Inter,
        'Segoe UI',
        sans-serif;
}
.container {
    width: min(1240px, 94%);
    max-width: 1240px;
    margin: auto;
}
.cabinet-header {
    background: #19243a;
    color: white;
}
.cabinet-header__content,
.cabinet-header__brand,
.cabinet-header__user,
.page-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}
.cabinet-header__content {
    min-height: 68px;
    gap: 28px;
}
.cabinet-header__brand {
    font-size: 22px;
    font-weight: 720;
    letter-spacing: -0.7px;
}
.cabinet-header__brand svg {
    color: #7fe4cb;
}
.cabinet-header__section {
    color: #c9d4e6;
    border-left: 1px solid #536078;
    padding-left: 28px;
}
.cabinet-header__user {
    margin-left: auto;
    font-weight: 550;
    font-size: 13px;
    color: white;
    text-decoration: none;
}
.cabinet-header__user:hover {
    text-decoration: underline;
}
.cabinet-main {
    padding: 30px 0 52px;
}
.page-heading {
    justify-content: space-between;
    margin-bottom: 22px;
}
h1 {
    font-size: clamp(24px, 3vw, 31px);
    letter-spacing: -0.8px;
    font-weight: 700;
}
.order-overview {
    display: grid;
    grid-template-columns: minmax(0, 1.95fr) minmax(335px, 1fr);
    gap: 20px;
}
.state-message {
    padding: 50px;
    text-align: center;
}
.retry-button {
    padding: 12px 20px;
    background: var(--accent);
    color: white;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 12px;
}
@media (max-width: 980px) {
    .order-overview {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .cabinet-header__section {
        display: none;
    }
}
@media (max-width: 640px) {
    .container {
        width: calc(100% - 28px);
    }
    .cabinet-header__content {
        gap: 10px;
        min-height: 58px;
    }
    .cabinet-header__brand {
        font-size: 19px;
        gap: 6px;
    }
    .cabinet-header__user {
        font-size: 12px;
        text-align: right;
        line-height: 1.3;
    }
    .cabinet-header__user svg {
        display: none;
    }
    .page-heading {
        align-items: stretch;
        flex-direction: column;
        margin-bottom: 16px;
    }
    .cabinet-main {
        padding: 20px 0;
    }
}
</style>
