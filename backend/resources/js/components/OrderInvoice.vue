<script setup>
import { computed } from 'vue';
import { formatMoney } from '../utils/formatMoney';
import { PAYMENT_STATUSES } from '../constants/orderStatuses';

const props = defineProps({
    invoice: {
        type: Object,
        default: null,
    },
    status: {
        type: String,
        required: true,
    },
    processedCount: {
        type: Number,
        required: true,
    },
});

const paymentLabel = computed(() => {
    return PAYMENT_STATUSES[props.invoice?.paymentStatus] ?? 'Уточняется';
});
</script>

<template>
    <section class="invoice">
        <div class="invoice__header">
            <h2>
                <svg
                    aria-hidden="true"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path
                        d="M5 2h10l4 4v16H5z M9 11h6 M9 15h6 M14 2v5h5"
                    /></svg
                >Счёт
            </h2>

            <span
                v-if="invoice"
                class="payment-badge"
                :class="{
                    'payment-badge--paid': invoice.paymentStatus === 'paid',
                }"
            >
                {{ paymentLabel }}
            </span>
        </div>

        <template v-if="invoice">
            <p class="invoice__number">№{{ invoice.number }}</p>

            <p class="invoice__amount">
                {{ formatMoney(invoice.totalKopecks, invoice.currency) }}
            </p>

            <p
                v-if="status === 'partially_matched'"
                class="invoice__description"
            >
                Сумма за {{ processedCount }} позиций. После завершения подбора
                итог может измениться.
            </p>

            <p v-else class="invoice__description">
                Итоговая сумма по подобранным товарам.
            </p>

            <a
                v-if="invoice.downloadUrl"
                :href="invoice.downloadUrl"
                :download="invoice.number + '.pdf'"
                class="invoice__download"
            >
                <svg
                    aria-hidden="true"
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M12 3v12 M6 9l6 6 6-6 M4 15v5h16v-5" />
                </svg>
                Скачать счёт

                <span class="invoice__format"> PDF </span>
            </a>

            <p v-else>Файл счёта временно недоступен.</p>

            <p class="invoice__notice">Учебный счёт · Не для оплаты</p>
        </template>

        <div v-else class="invoice__empty">
            <h3>Счёт формируется</h3>

            <p>
                Счёт станет доступен после подбора товаров и согласования цен.
            </p>
        </div>
    </section>
</template>

<style scoped>
.invoice {
    display: flex;
    flex-direction: column;
}
.invoice__number,
.invoice__notice,
.invoice__description,
.invoice__empty p {
    color: var(--muted);
}
.invoice__number {
    margin-top: 16px;
    font-size: 13px;
}
.invoice__amount {
    margin: 4px 0;
    font-size: clamp(29px, 3vw, 36px);
    font-weight: 720;
    letter-spacing: -1px;
    font-variant-numeric: tabular-nums;
}
.invoice__description {
    margin-bottom: 20px;
}
.invoice__download {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: auto;
    padding: 14px 8px;
    border-radius: 9px;
    background: var(--accent);
    color: white;
    font-weight: 650;
    text-decoration: none;
}
.invoice__download:hover {
    background: #075a48;
}
.invoice__format {
    background: #ffffff25;
    font-size: 11px;
    border-radius: 4px;
    padding: 1px 5px;
}
.invoice__notice {
    margin-top: 10px;
    text-align: center;
    font-size: 12px;
}
.invoice__empty {
    margin: auto 0;
    padding: 24px 0;
}
.invoice__empty h3 {
    font-weight: 650;
    margin-bottom: 8px;
}
</style>
