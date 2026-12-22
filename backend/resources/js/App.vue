<script setup>
import { onMounted, ref } from 'vue';

const order = ref(null);
const loading = ref(true);
const error = ref('');

async function loadOrder() {
    loading.value = true;
    error.value = '';

    try {
        const response = await fetch('/api/orders/853933', {
            headers: { Accept: 'application/json' },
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

function formatMoney(kopecks, currency) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency,
    }).format(kopecks / 100);
}

onMounted(loadOrder);
</script>

<template>
    <main>
        <p v-if="loading" role="status">Загружаем заявку…</p>

        <div v-else-if="error">
            <p role="alert">{{ error }}</p>
            <button type="button" @click="loadOrder">Повторить</button>
        </div>

        <template v-else-if="order">
            <h1>Заявка №{{ order.number }}</h1>

            <section aria-labelledby="invoice-heading">
                <h2 id="invoice-heading">Счёт</h2>

                <template v-if="order.invoice">
                    <p>Счёт №{{ order.invoice.number }}</p>
                    <p>{{ formatMoney(order.invoice.totalKopecks, order.invoice.currency) }}</p>
                    <p>Учебный счёт. Оплата не требуется.</p>

                    <a v-if="order.invoice.downloadUrl" :href="order.invoice.downloadUrl">
                        Скачать счёт (PDF)
                    </a>
                    <p v-else>Файл счёта пока недоступен.</p>
                </template>

                <p v-else>Счёт ещё не выставлен.</p>
            </section>
        </template>
    </main>
</template>