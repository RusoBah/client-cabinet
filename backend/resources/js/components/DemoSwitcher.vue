<script setup>
import { ORDER_STATUSES } from '../constants/orderStatuses';

defineProps({
    currentStatus: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['change-status']);
</script>

<template>
    <div class="demo-switcher">
        <label for="demo-status">
            Демо
        </label>

        <select
            id="demo-status"
            :value="currentStatus"
            @change="emit('change-status', $event.target.value)"
        >
            <option
                v-for="status in ORDER_STATUSES"
                :key="status.code"
                :value="status.code"
            >
                {{ status.title }}
            </option>
        </select>
    </div>
</template>

<style scoped>
.demo-switcher {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 14px;
}

.demo-switcher label {
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
}

.demo-switcher select {
    border: none;
    border-left: 1px solid #e2e8f0;
    background: white;
    padding: 4px 12px;
    color: #1e293b;
    font-size: 14px;
    cursor: pointer;
    min-width: 0;
}

.demo-switcher select:focus-visible {
    outline: 2px solid #08775e;
    outline-offset: 3px;
}

@media (max-width: 600px) {
    .demo-switcher {
        width: 100%;
        box-sizing: border-box;
    }

    .demo-switcher select {
        flex: 1;
    }
}
</style>