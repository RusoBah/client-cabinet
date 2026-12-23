<script setup>
defineProps({
    payer: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <section id="payer" class="payer" tabindex="-1">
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
                    d="M4 22V3h11v19 M15 10h5v12 M8 7h3 M8 11h3 M8 15h3 M2 22h20"
                /></svg
            >Реквизиты покупателя
        </h2>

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
    margin-top: 20px;
    scroll-margin: 20px;
}
.payer__details {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1.5fr 1.5fr;
    gap: 20px;
    margin-top: 20px;
}
dt {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 6px;
}
dd {
    font-weight: 550;
    overflow-wrap: anywhere;
}
a {
    color: var(--accent);
    text-decoration: underline;
    text-underline-offset: 3px;
}
@media (max-width: 1040px) {
    .payer__details {
        grid-template-columns: 1fr 1fr;
    }
}
@media (max-width: 560px) {
    .payer__details {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .payer {
        margin-top: 14px;
    }
}
</style>
