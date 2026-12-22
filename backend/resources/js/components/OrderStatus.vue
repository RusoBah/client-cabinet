<script setup>
import { computed } from 'vue';
import { ORDER_STATUSES } from '../constants/orderStatuses';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
    processedCount: {
        type: Number,
        required: true,
    },
    totalCount: {
        type: Number,
        required: true,
    },
});
/*Метод findIndex() возвращает индекс найденного элемента массива.  */
const currentIndex = computed(() => {
    return ORDER_STATUSES.findIndex(
        item => item.code === props.status
    );
});

const currentStage = computed(() => {
    return ORDER_STATUSES[currentIndex.value];
});

function getStepClass(index) {
    if (index < currentIndex.value) {
        return 'step--completed';
    }

    if (index === currentIndex.value) {
        return 'step--active';
    }

    return 'step--pending';
}
</script>

<template>
    <section class="order-status" aria-live="polite">
        <div class="order-status__header">
            <h2>Обработка заявки</h2>

            <span class="status-badge">
                {{ currentStage?.badge ?? 'Уточняется' }}
            </span>
        </div>

        <ol class="steps">
            <li
                v-for="(step, index) in ORDER_STATUSES"
                :key="step.code"
                class="step"
                :class="getStepClass(index)"
                :aria-current="index === currentIndex ? 'step' : undefined"
            >
                <div class="step__circle">
                    <span v-if="index < currentIndex">
                        ✓
                    </span>

                    <span v-else>
                        {{ index + 1 }}
                    </span>
                </div>

                <span class="step__title">
                    {{ step.title }}
                </span>
            </li>
        </ol>

        <div class="status-info">
            <h3>
                Подобрано {{ processedCount }}
                из {{ totalCount }} позиций
            </h3>

            <p>{{ currentStage?.description }}</p>

            <p class="status-info__action">
                {{ currentStage?.action }}
            </p>
        </div>
    </section>
</template>

<style scoped>
.order-status {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 26px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    min-width: 0;
}

.order-status__header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.order-status__header h2 {
    margin: 0;
    font-size: 19px;
    font-weight: 600;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 12px;
    border-radius: 20px;
    background: #e2f7ed;
    color: #08775e;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.status-badge::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.steps {
    display: flex;
    list-style: none;
    margin: 36px 0;
    padding: 0;
}

.step {
    position: relative;
    flex: 1;
    text-align: center;
}

.step:not(:first-child)::before {
    content: '';
    position: absolute;
    top: 18px;
    left: -50%;
    width: 100%;
    height: 2px;
    background: #e2e8f0;
}

.step.step--completed::before,
.step.step--active::before {
    background: #0c9475;
}

.step__circle {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 38px;
    height: 38px;
    margin: 0 auto 12px;
    border: 2px solid #dce3eb;
    border-radius: 50%;
    background: #ffffff;
    color: #64748b;
    font-weight: 600;
    box-sizing: border-box;
    outline: 5px solid white;
}

.step--completed .step__circle,
.step--active .step__circle {
    background: #08775e;
    border-color: #08775e;
    color: #ffffff;
}

.step--active .step__circle {
    outline: 6px solid #d8f4eb;
}

.step__title {
    display: block;
    padding: 0 4px;
    color: #64748b;
    font-size: 13px;
    line-height: 1.5;
}

.step--active .step__title,
.step--completed .step__title {
    color: #08775e;
}

.step--active .step__title {
    font-weight: 700;
}

.status-info {
    padding: 18px;
    background: #edf9f5;
    border-radius: 12px;
}

.status-info h3 {
    margin: 0 0 8px;
    font-size: 15px;
    font-weight: 600;
    color: #075e49;
}

.status-info p {
    margin: 0;
    font-size: 14px;
    line-height: 1.6;
    color: #475569;
}

.status-info .status-info__action {
    margin-top: 6px;
    font-weight: 500;
}

@media (max-width: 600px) {
    .order-status {
        padding: 18px;
    }

    .order-status__header h2 {
        font-size: 17px;
    }

    .steps {
        flex-direction: column;
        gap: 18px;
        margin: 24px 0;
    }

    .step {
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: left;
    }

    .step__circle {
        width: 32px;
        height: 32px;
        margin: 0;
        flex-shrink: 0;
    }

    .step:not(:first-child)::before {
        top: -20px;
        left: 15px;
        width: 2px;
        height: 22px;
    }

    .step__title {
        font-size: 14px;
    }
}
</style>