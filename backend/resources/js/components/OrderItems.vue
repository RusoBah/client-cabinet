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
    return props.items.filter(
        item => item.status === 'matched'
    ).length;
});

const pendingCount = computed(() => {
    return props.items.filter(
        item => item.status === 'pending'
    ).length;
});

const unavailableCount = computed(() => {
    return props.items.filter(
        item => item.status === 'unavailable'
    ).length;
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
            label: props.status === 'received'
                ? 'Приняты'
                : 'В подборе',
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

    return props.items.filter(
        item => item.status === activeFilter.value
    );
});
</script>

<template>
    <section class="order-items">
        <div class="order-items__header">
            <h2>Товары в заявке</h2>

            <div class="order-items__filters">
                <button
                    v-for="filter in filters"
                    :key="filter.value"
                    type="button"
                    class="filter-button"
                    :class="{
                        'filter-button--active': activeFilter === filter.value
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
                    <tr
                        v-for="item in filteredItems"
                        :key="item.position"
                    >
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

                            <span
                                v-else
                                class="status-pending"
                            >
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

                        <td
                            data-label="Сумма"
                            class="item-total"
                        >
                            {{ formatMoney(item.lineTotalKopecks, currency) }}
                        </td>

                        <td data-label="Отгрузка">
                            {{ item.shippingEta ?? '—' }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <p
                v-if="filteredItems.length === 0"
                class="order-items__empty"
            >
                В этой группе пока нет товаров.
            </p>
        </div>

        <div class="order-items__footer">
            <div>
                <p class="order-items__summary">
                    Подобрано {{ matchedCount }}
                    из {{ items.length }} позиций
                </p>

                <p
                    v-if="totalKopecks === null"
                    class="order-items__notice"
                >
                    Стоимость появится после подбора товаров.
                </p>

                <p
                    v-else-if="pendingCount > 0"
                    class="order-items__notice"
                >
                    В итог включены только оценённые позиции.
                    После завершения подбора сумма может измениться.
                </p>

                <p
                    v-else-if="unavailableCount > 0"
                    class="order-items__notice"
                >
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
.status-unavailable {
    display: inline-block;
    padding: 6px 12px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
}

.order-items {
    background: #ffffff;
    border: 1px solid #e3e8ef;
    border-radius: 14px;
    overflow: hidden;
    margin-top: 24px;
}

.order-items__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 24px;
}

.order-items__header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    color: #1e293b;
}

.order-items__filters {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    padding: 4px;
    background: #f1f5f9;
    border-radius: 10px;
}

.filter-button {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border: none;
    border-radius: 7px;
    background: transparent;
    color: #64748b;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.2s, color 0.2s;
}

.filter-button:hover {
    color: #08775e;
}

.filter-button--active {
    background: #ffffff;
    color: #08775e;
    box-shadow: 0 1px 4px rgb(0 0 0 / 8%);
}

.filter-button:focus-visible {
    outline: 2px solid #08775e;
    outline-offset: 2px;
}

.filter-count {
    font-size: 12px;
    font-weight: 600;
}

.order-items__table {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #f8fafc;
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
    text-align: left;
}

th,
td {
    padding: 18px 16px;
    border-top: 1px solid #e3e8ef;
    vertical-align: middle;
}

td {
    color: #334155;
    font-size: 14px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

tbody tr:hover {
    background: #f8fafc;
}

th:nth-child(2) {
    width: 22%;
}

th:nth-child(3) {
    width: 27%;
}

th:nth-child(4),
th:nth-child(5),
th:nth-child(6),
td:nth-child(4),
td:nth-child(5),
td:nth-child(6) {
    text-align: right;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.supplier-name {
    margin: 0;
    font-weight: 500;
    color: #1e293b;
}

.supplier-sku {
    display: block;
    margin-top: 6px;
    color: #64748b;
    font-size: 12px;
}

.status-pending {
    display: inline-block;
    padding: 6px 12px;
    background: #fff3dc;
    color: #925b00;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
}

.item-total {
    font-weight: 600;
    color: #1e293b;
}

.order-items__footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 24px;
    border-top: 1px solid #e3e8ef;
}

.order-items__summary {
    margin: 0;
    font-weight: 600;
    color: #1e293b;
}

.order-items__notice {
    margin: 6px 0 0;
    color: #64748b;
    font-size: 13px;
}

.order-items__total {
    display: flex;
    flex-direction: column;
    text-align: right;
    white-space: nowrap;
}

.order-items__total span {
    font-size: 13px;
    color: #64748b;
}

.order-items__total strong {
    font-size: 26px;
    color: #1e293b;
    font-weight: 700;
}

.order-items__empty {
    padding: 32px;
    text-align: center;
    color: #64748b;
}

@media (max-width: 900px) {
    .order-items__header,
    .order-items__footer {
        flex-direction: column;
        align-items: flex-start;
        padding: 16px;
    }

    .order-items__filters {
        width: 100%;
        box-sizing: border-box;
    }

    .filter-button {
        padding: 8px;
        font-size: 13px;
    }

    .order-items__total {
        text-align: left;
    }

    table,
    tbody {
        display: block;
    }

    thead {
        display: none;
    }

    tbody tr {
        display: block;
        padding: 16px;
        border-top: 1px solid #e3e8ef;
    }

    tbody td {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        border: none;
        padding: 8px 0;
        text-align: right;
    }

    tbody td::before {
        content: attr(data-label);
        flex-shrink: 0;
        color: #64748b;
        font-size: 13px;
        font-weight: 400;
    }

    tbody td:nth-child(2),
    tbody td:nth-child(3) {
        display: block;
        text-align: left;
    }

    tbody td:nth-child(2)::before,
    tbody td:nth-child(3)::before {
        display: block;
        margin-bottom: 5px;
    }
}
</style>