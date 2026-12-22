<script setup>
import { ref, computed } from 'vue';
import { formatMoney } from '../utils/formatMoney';

const props = defineProps({
    items: {
        type: Array,
        required: true,
    },
    currency: {
        type: String,
        required: true,
    },
    totalKopecks: {
        type: Number,
        default: null,
    },
    status: {
        type: String,
        required: true,
    },
});

const activeFilter = ref('all');

const matchedCount = computed(() => {
    return props.items.filter((item) => item.status === 'matched').length;
});

const pendingCount = computed(() => {
    return props.items.filter((item) => item.status === 'pending').length;
});

const unavailableCount = computed(() => {
    return props.items.filter((item) => item.status === 'unavailable').length;
});

const filters = computed(() => {
    const result = [
        {
            value: 'all',
            label: 'Все',
            count: props.items.length,
        },
        {
            value: 'matched',
            label: 'Подобраны',
            count: matchedCount.value,
        },
    ];

    if (pendingCount.value > 0) {
        result.push({
            value: 'pending',
            label: props.status === 'received' ? 'Приняты' : 'В подборе',
            count: pendingCount.value,
        });
    }

    if (unavailableCount.value > 0) {
        result.push({
            value: 'unavailable',
            label: 'Нет предложения',
            count: unavailableCount.value,
        });
    }

    return result;
});

const filteredItems = computed(() => {
    if (activeFilter.value === 'all') {
        return props.items;
    }

    return props.items.filter((item) => item.status === activeFilter.value);
});
</script>

<template>
    <section class="order-items">
        <div class="order-items__header">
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
                        d="M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5 M12 12v10 M8 5l9 5"
                    /></svg
                >Товары в заявке
            </h2>

            <div class="order-items__filters">
                <button
                    v-for="filter in filters"
                    :key="filter.value"
                    type="button"
                    class="filter-button"
                    :class="{
                        'filter-button--active': activeFilter === filter.value,
                    }"
                    :aria-pressed="activeFilter === filter.value"
                    @click="activeFilter = filter.value"
                >
                    {{ filter.label }}

                    <span class="filter-count">
                        {{ filter.count }}
                    </span>
                </button>
            </div>
        </div>

        <div class="order-items__table">
            <table>
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Ваша заявка</th>
                        <th>Предложение поставщика</th>
                        <th>Кол-во</th>
                        <th>Цена за ед.</th>
                        <th>Сумма</th>
                        <th>Отгрузка</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="item in filteredItems" :key="item.position">
                        <td data-label="Позиция">
                            {{ item.position }}
                        </td>

                        <td data-label="Ваша заявка">
                            {{ item.clientName }}
                        </td>

                        <td data-label="Предложение поставщика">
                            <div v-if="item.status === 'matched'">
                                <p class="supplier-name">
                                    {{ item.supplierName }}
                                </p>

                                <span
                                    v-if="item.supplierSku"
                                    class="supplier-sku"
                                >
                                    Артикул: {{ item.supplierSku }}
                                </span>
                            </div>

                            <span
                                v-else-if="item.status === 'unavailable'"
                                class="status-unavailable"
                            >
                                Нет предложения
                            </span>

                            <span v-else class="status-pending">
                                {{
                                    status === 'received'
                                        ? 'Принято'
                                        : 'Ожидает подбора'
                                }}
                            </span>
                        </td>

                        <td data-label="Количество">
                            {{ item.quantity }} {{ item.unit }}
                        </td>

                        <td data-label="Цена за единицу">
                            {{ formatMoney(item.unitPriceKopecks, currency) }}
                        </td>

                        <td data-label="Сумма" class="item-total">
                            {{ formatMoney(item.lineTotalKopecks, currency) }}
                        </td>

                        <td data-label="Отгрузка">
                            {{ item.shippingEta ?? '—' }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <p v-if="filteredItems.length === 0" class="order-items__empty">
                В этой группе пока нет товаров.
            </p>
        </div>

        <div class="order-items__footer">
            <div>
                <p class="order-items__summary">
                    Подобрано {{ matchedCount }} из {{ items.length }} позиций
                </p>

                <p v-if="totalKopecks === null" class="order-items__notice">
                    Стоимость появится после подбора товаров.
                </p>

                <p v-else-if="pendingCount > 0" class="order-items__notice">
                    В итог включены только оценённые позиции. После завершения
                    подбора сумма может измениться.
                </p>

                <p v-else-if="unavailableCount > 0" class="order-items__notice">
                    Позиции без предложения исключены из итоговой суммы.
                </p>
            </div>

            <div class="order-items__total">
                <span>
                    {{
                        status === 'completed'
                            ? 'Итого'
                            : 'Предварительный итог'
                    }}
                </span>

                <strong>
                    {{ formatMoney(totalKopecks, currency) }}
                </strong>
            </div>
        </div>
    </section>
</template>

<style scoped>
.order-items {
    margin-top: 20px;
    overflow: hidden;
}
.order-items__header,
.order-items__footer {
    padding: 20px var(--pad);
}
.order-items__filters,
.filter-button {
    display: flex;
    align-items: center;
}
.order-items__filters {
    gap: 3px;
    padding: 4px;
    border-radius: 10px;
    background: #f1f4f8;
    flex-wrap: wrap;
}
.filter-button {
    gap: 7px;
    padding: 8px 12px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 7px;
    color: var(--muted);
    cursor: pointer;
}
.filter-button:hover {
    color: var(--ink);
}
.filter-button--active {
    background: white;
    color: var(--accent);
    box-shadow: 0 1px 4px #1c30431c;
}
.filter-count {
    font-size: 12px;
}
table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}
th,
td {
    border-top: 1px solid var(--line);
    padding: 17px 10px;
}
th {
    padding-block: 12px;
    background: #f8f9fc;
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}
td:first-child,
th:first-child {
    padding-left: var(--pad);
    color: var(--muted);
}
td:last-child,
th:last-child {
    padding-right: var(--pad);
    color: var(--muted);
    width: 17%;
}
td:nth-child(2) {
    width: 22%;
}
td:nth-child(3) {
    width: 27%;
}
:is(td, th):nth-child(n + 4):not(:last-child) {
    text-align: right;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.supplier-name {
    font-weight: 550;
}
.supplier-sku {
    display: block;
    color: var(--muted);
    font-size: 12px;
    margin-top: 5px;
}
.item-total,
.order-items__summary {
    font-weight: 650;
}
tbody tr:hover {
    background: #f8fbfd;
}
.order-items__footer {
    border-top: 1px solid var(--line);
    background: #fafbfd;
}
.order-items__notice,
.order-items__total span,
.order-items__empty {
    font-size: 13px;
    color: var(--muted);
}
.order-items__empty {
    padding: 24px;
    text-align: center;
}
.order-items__total {
    display: flex;
    flex-direction: column;
    text-align: right;
    white-space: nowrap;
}
.order-items__total strong {
    font-size: 25px;
    letter-spacing: -0.6px;
}
@media (max-width: 980px) {
    .order-items {
        margin-top: 14px;
    }
    table,
    tbody {
        display: block;
    }
    thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip-path: inset(50%);
    }
    tbody tr {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        border-top: 1px solid var(--line);
        padding: var(--pad);
    }
    tbody tr td:nth-child(n) {
        display: block;
        text-align: left;
        width: auto;
        padding: 0;
        border: 0;
        white-space: normal;
        overflow-wrap: anywhere;
    }
    td::before {
        display: block;
        content: attr(data-label);
        font-size: 12px;
        font-weight: 450;
        color: var(--muted);
        margin-bottom: 3px;
    }
    td:first-child,
    td:nth-child(2),
    td:nth-child(3),
    td:last-child {
        grid-column: 1/-1;
    }
    td:first-child {
        display: flex !important;
        gap: 5px;
        align-items: baseline;
    }
    td:nth-child(3) {
        background: #f5f8fa;
        border-radius: 8px;
        padding: 12px !important;
    }
}
@media (max-width: 720px) {
    .order-items__header,
    .order-items__footer {
        flex-direction: column;
        align-items: stretch;
    }
    .filter-button {
        padding: 9px 7px;
    }
    .order-items__total {
        text-align: left;
    }
}
@media (max-width: 400px) {
    tbody tr {
        grid-template-columns: 1fr 1fr;
    }
    td:nth-child(4) {
        grid-column: 1/-1;
    }
}
</style>
