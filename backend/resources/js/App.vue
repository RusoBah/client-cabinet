<script setup>
import { onMounted, ref } from 'vue';
import OrderItems from './components/OrderItems.vue';
import { formatMoney } from './utils/formatMoney';

const order = ref(null);
const loading = ref(true);
const error = ref('');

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
        error.value = 'Не удалось загрузить заявку. Попробуйте ещё раз.';
    } finally {
        loading.value = false;
    }
}

onMounted(loadOrder);
</script>

<template>
    <main class="cabinet">
        <p v-if="loading" role="status">
            Загружаем заявку…
        </p>

        <div v-else-if="error" role="alert">
            <p>{{ error }}</p>

            <button type="button" @click="loadOrder">
                Повторить
            </button>
        </div>

        <template v-else-if="order">
            <h1 class="cabinet__title">
                Заявка №{{ order.number }}
            </h1>

            <section class="invoice">
                <h2>Счёт</h2>

                <template v-if="order.invoice">
                    <p>Счёт №{{ order.invoice.number }}</p>

                    <p class="invoice__amount">
                        {{
                            formatMoney(
                                order.invoice.totalKopecks,
                                order.invoice.currency
                            )
                        }}
                    </p>

                    <a
                        v-if="order.invoice.downloadUrl"
                        :href="order.invoice.downloadUrl"
                        class="invoice__download"
                    >
                        Скачать счёт (PDF)
                    </a>

                    <p v-else>
                        Файл счёта пока недоступен.
                    </p>

                    <p class="invoice__notice">
                        Учебный счёт. Оплата не требуется.
                    </p>
                </template>

                <p v-else>
                    Счёт ещё не выставлен.
                </p>
            </section>

            <OrderItems
                :items="order.items"
                :currency="order.currency"
                :total-kopecks="order.totalKopecks"
            />
        </template>
    </main>
</template>

<style scoped>
.cabinet {
    max-width: 1280px;
    margin: 0 auto;
    padding: 32px 24px;
    font-family: Arial, sans-serif;
    color: #1e293b;
}

.cabinet__title {
    margin: 0 0 24px;
    font-size: 30px;
    font-weight: 700;
}

.invoice {
    padding: 24px;
    background: #ffffff;
    border: 1px solid #e3e8ef;
    border-radius: 14px;
}

.invoice h2 {
    margin: 0 0 12px;
    font-size: 20px;
    font-weight: 600;
}

.invoice__amount {
    margin: 16px 0;
    font-size: 28px;
    font-weight: 700;
}

.invoice__download {
    display: inline-block;
    padding: 12px 24px;
    background: #08775e;
    color: #ffffff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
}

.invoice__download:hover {
    background: #065f4a;
}

.invoice__notice {
    margin-top: 12px;
    font-size: 13px;
    color: #64748b;
}

@media (max-width: 600px) {
    .cabinet {
        padding: 20px 12px;
    }

    .cabinet__title {
        font-size: 24px;
    }
}
</style>