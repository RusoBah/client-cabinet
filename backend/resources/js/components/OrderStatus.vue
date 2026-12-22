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
    return ORDER_STATUSES.findIndex((item) => item.code === props.status);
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
                    <path d="M4 5h16v16H4z M9 5V2h6v3 M8 13l3 3 5-6" /></svg
                >Обработка заявки
            </h2>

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
                    <span v-if="index < currentIndex"> ✓ </span>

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
            <h3>Подобрано {{ processedCount }} из {{ totalCount }} позиций</h3>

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
}
.steps {
    display: flex;
    margin: 30px -12px;
    padding: 0;
    list-style: none;
}
.step {
    position: relative;
    flex: 1;
    text-align: center;
    color: var(--muted);
    font-size: 13px;
    font-weight: 550;
}
.step + .step::before {
    content: '';
    position: absolute;
    top: 17px;
    left: -50%;
    width: 100%;
    height: 2px;
    background: var(--line);
}
.step__circle {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    margin: 0 auto 12px;
    width: 36px;
    height: 36px;
    background: white;
    border: 2px solid var(--line);
    outline: 5px solid white;
    border-radius: 50%;
}
.step--completed,
.step--active {
    color: var(--accent);
}
.step--active {
    font-weight: 700;
}
.step--completed .step__circle,
.step--active .step__circle,
.step.step--completed::before,
.step.step--active::before {
    background: var(--accent);
    border-color: var(--accent);
    color: white;
}
.step--active .step__circle {
    outline-color: #cdf1e5;
}
.status-info {
    background: #edf8f5;
    border-radius: 10px;
    padding: 16px 18px;
    font-size: 14px;
    color: #42586a;
}
.status-info h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #09644f;
    font-size: 15px;
    font-weight: 650;
    margin-bottom: 5px;
}
.status-info__action {
    margin-top: 4px;
}
@media (max-width: 620px) {
    .steps {
        flex-direction: column;
        gap: 17px;
        margin: 22px 0;
    }
    .step {
        display: flex;
        align-items: center;
        gap: 13px;
        text-align: left;
    }
    .step__circle {
        margin: 0;
        width: 30px;
        height: 30px;
        outline-width: 3px;
    }
    .step + .step::before {
        top: -18px;
        left: 14px;
        width: 2px;
        height: 20px;
    }
    .status-info {
        padding: 13px;
    }
}
</style>
