<script setup>
defineProps({
    payer: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <section class="payer">
        <h2>Реквизиты покупателя</h2>

        <dl class="payer__details">
            <div class="payer__field">
                <dt>Организация</dt>
                <dd>{{ payer.name }}</dd>
            </div>

            <div class="payer__field">
                <dt>ИНН</dt>
                <dd>{{ payer.inn }}</dd>
            </div>

            <div class="payer__field">
                <dt>КПП</dt>
                <dd>{{ payer.kpp ?? '—' }}</dd>
            </div>

            <div class="payer__field">
                <dt>Юридический адрес</dt>
                <dd>{{ payer.address }}</dd>
            </div>

            <div class="payer__field">
                <dt>Электронная почта</dt>

                <dd>
                    <a :href="`mailto:${payer.email}`">
                        {{ payer.email }}
                    </a>
                </dd>
            </div>
        </dl>
    </section>
</template>

<style scoped>
.payer {
    margin-top: 24px;
    padding: 26px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
}

.payer h2 {
    margin: 0 0 22px;
    font-size: 19px;
    font-weight: 600;
}

.payer__details {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.5fr 1.5fr;
    gap: 20px;
    margin: 0;
}

.payer__field {
    min-width: 0;
}

.payer__field dt {
    margin-bottom: 7px;
    font-size: 13px;
    color: #64748b;
}

.payer__field dd {
    margin: 0;
    font-size: 14px;
    font-weight: 500;
    color: #1e293b;
    overflow-wrap: anywhere;
}

.payer__field a {
    color: #08775e;
    text-decoration: none;
}

.payer__field a:hover {
    text-decoration: underline;
}

@media (max-width: 1000px) {
    .payer__details {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .payer {
        padding: 18px;
    }

    .payer__details {
        grid-template-columns: 1fr;
    }
}
</style>