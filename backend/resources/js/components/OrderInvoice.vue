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
    return PAYMENT_STATUSES[props.invoice?.paymentStatus]
        ?? 'Уточняется';
});
</script>

<template>
    <section class="invoice">
        <div class="invoice__header">
            <h2>Счёт</h2>

            <span
                v-if="invoice"
                class="payment-badge"
                :class="{
                    'payment-badge--paid':
                        invoice.paymentStatus === 'paid'
                }"
            >
                {{ paymentLabel }}
            </span>
        </div>

        <template v-if="invoice">
            <p class="invoice__number">
                №{{ invoice.number }}
            </p>

            <p class="invoice__amount">
                {{
                    formatMoney(
                        invoice.totalKopecks,
                        invoice.currency
                    )
                }}
            </p>

            <p
                v-if="status === 'partially_matched'"
                class="invoice__description"
            >
                Сумма за {{ processedCount }} позиций.
                После завершения подбора итог может измениться.
            </p>

            <p
                v-else
                class="invoice__description"
            >
                Итоговая сумма по подобранным товарам.
            </p>

            <a
                v-if="invoice.downloadUrl"
                :href="invoice.downloadUrl"
                class="invoice__download"
            >
                Скачать счёт

                <span class="invoice__format">
                    PDF
                </span>
            </a>

            <p v-else>
                Файл счёта временно недоступен.
            </p>

            <p class="invoice__notice">
                Учебный счёт · Не для оплаты
            </p>
        </template>

        <div v-else class="invoice__empty">
            <h3>Счёт формируется</h3>

            <p>
                Счёт станет доступен после подбора товаров
                и согласования цен.
            </p>
        </div>
    </section>
</template>

<style scoped>
.invoice {
    display: flex;
    flex-direction: column;
    padding: 26px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    min-width: 0;
}

.invoice__header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.invoice__header h2 {
    margin: 0;
    font-size: 19px;
    font-weight: 600;
}

.payment-badge {
    background: #fff3dc;
    color: #925b00;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.payment-badge--paid {
    background: #e2f7ed;
    color: #08775e;
}

.invoice__number {
    margin: 16px 0 0;
    color: #64748b;
    font-size: 13px;
}

.invoice__amount {
    margin: 8px 0;
    font-size: 34px;
    font-weight: 700;
    letter-spacing: -1px;
    color: #17243b;
}

.invoice__description {
    margin: 0 0 22px;
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
}

.invoice__download {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    margin-top: auto;
    padding: 15px;
    background: #08775e;
    color: #ffffff;
    border-radius: 10px;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    transition: background-color 0.2s;
}

.invoice__download:hover {
    background: #065f4a;
}

.invoice__format {
    background: rgb(255 255 255 / 18%);
    padding: 3px 6px;
    border-radius: 4px;
    font-size: 11px;
}

.invoice__notice {
    margin: 12px 0 0;
    color: #64748b;
    font-size: 12px;
    text-align: center;
}

.invoice__empty {
    margin: auto 0;
    padding: 32px 0;
}

.invoice__empty h3 {
    margin-bottom: 8px;
    font-size: 17px;
}

.invoice__empty p {
    color: #64748b;
    line-height: 1.6;
}

@media (max-width: 600px) {
    .invoice {
        padding: 18px;
    }
}
</style>