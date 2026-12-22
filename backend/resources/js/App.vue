<script setup>
import { ref } from 'vue';

const clicks = ref(0);
</script>

<template>
    <main>
        <h1>Кабинет покупателя</h1>
        <button type="button" @click="clicks++">
            Нажатий: {{ clicks }}
        </button>
    </main>
</template>