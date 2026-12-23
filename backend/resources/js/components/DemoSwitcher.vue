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
        <label for="demo-status"
            ><svg
                aria-hidden="true"
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path
                    d="M3 7h5m4 0h9M3 17h10m4 0h4 M8 5h4v4H8z M13 15h4v4h-4z"
                />
            </svg>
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
    background: white;
    border: 1px solid var(--line);
    border-radius: 9px;
    padding: 0 12px;
    color: var(--muted);
    font-size: 13px;
}
label {
    display: flex;
    align-items: center;
    gap: 7px;
}
select {
    flex: 1;
    min-width: 0;
    color: var(--ink);
    background: white;
    cursor: pointer;
    font-weight: 550;
    padding: 11px 6px;
    border-left: 1px solid var(--line);
}
</style>
