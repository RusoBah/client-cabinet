<script setup>
import { computed, ref, onMounted } from "vue";
import {
  Layers,
  ClipboardList,
  ChevronDown,
  Building2,
  Check,
  Download,
  SlidersHorizontal,
  Clock3,
  FileText,
  ArrowRight,
  X,
  PackageCheck,
  Search,
} from "lucide-vue-next";
import { steps, money, snapshot } from "./order";
const order = ref(null),
  failed = ref(false),
  stage = ref(2),
  filter = ref(0),
  dialog = ref();
async function load() {
  failed.value = false;
  try {
    const response = await fetch(
      import.meta.env.VITE_API || "./materials/order.json",
      { headers: { Accept: "application/json" } },
    );
    if (!response.ok) throw Error();
    order.value = await response.json();
  } catch {
    failed.value = true;
  }
}
onMounted(load);
const view = computed(() => snapshot(order.value, stage.value));
const rows = computed(() =>
  view.value.items.filter(
    (i) => !filter.value || (filter.value === 1) === (i.status === "matched"),
  ),
);
const messages = [
  "Получили список из 10 позиций. Скоро начнём проверять наличие у поставщиков. От вас пока ничего не требуется.",
  "Запросили цены и сроки отгрузки у поставщиков. Дождитесь первых предложений.",
  "Ищем тройник DN160/110 45°. Вы можете проверить подобранные товары и скачать счёт. Подтверждать заявку пока не нужно.",
  "Поставщики не нашли тройник DN160/110 45°. Проверьте предложение по остальным товарам и скачайте итоговый счёт.",
];
</script>
<template>
  <header>
    <nav>
      <strong><Layers />СнабПро</strong
      ><a href="#order"><ClipboardList />Моя заявка</a>
      <button v-if="order" @click="dialog.showModal()">
        <span class="avatar">УП</span
        ><span class="company">{{ order.payer.name }}</span
        ><ChevronDown />
      </button>
    </nav>
  </header>
  <main v-if="failed">
    Не удалось загрузить заявку. <button @click="load">Повторить</button>
  </main>
  <main v-else-if="!order">Загружаем заявку…</main>
  <main v-else id="order">
    <div class="heading">
      <h1>Заявка №{{ order.number }}</h1>
      <label class="demo"
        ><SlidersHorizontal />Демо
        <select v-model="stage" @change="filter = 0" aria-label="Этап заявки">
          <option v-for="(step, i) in steps" :key="i" :value="i">
            {{ step }}
          </option></select
        ><ChevronDown
      /></label>
    </div>
    <div class="grid" aria-live="polite">
      <section class="progress">
        <div class="line">
          <h2>Обработка заявки</h2>
          <span class="badge">{{
            stage === 3 ? "Завершена" : stage === 0 ? "Принята" : "В работе"
          }}</span>
        </div>
        <ol>
          <li
            v-for="(step, i) in steps"
            :key="step"
            :class="{ active: i === stage, done: i < stage }"
            :aria-current="i === stage ? 'step' : null"
          >
            <b
              ><Check v-if="i < stage" /><template v-else>{{
                i + 1
              }}</template></b
            >{{ step }}
          </li>
        </ol>
        <div class="note">
          <PackageCheck v-if="stage >= 2" /><Search v-else />
          <div>
            <strong>{{
              stage >= 2
                ? "Подобрано " +
                  view.count +
                  " из " +
                  view.items.length +
                  " позиций"
                : steps[stage]
            }}</strong>
            <p>{{ messages[stage] }}</p>
          </div>
        </div>
      </section>
      <section class="invoice">
        <div class="line">
          <h2><FileText />Счёт</h2>
          <span class="badge amber" v-if="stage >= 2">Не оплачен</span>
        </div>
        <template v-if="stage >= 2">
          <div class="sum">{{ money(view.total) }}</div>
          <p>
            {{
              stage === 2
                ? "Сумма за 9 позиций. Итог может измениться после подбора последнего товара."
                : "Итог за 9 позиций. Тройник не включён в счёт."
            }}
          </p>
          <a
            class="download"
            href="./materials/invoice-demo.pdf"
            :download="order.invoice.filename"
            ><Download />Скачать счёт <small>PDF</small></a
          >
          <small>Учебный счёт · Не для оплаты</small></template
        >
        <p v-else>
          Счёт появится после подбора товаров. Оплата пока не требуется.
        </p>
      </section>
    </div>
    <section class="products">
      <div class="line tools">
        <h2>Товары в заявке</h2>
        <div class="filters">
          <button
            v-for="(name, i) in [
              'Все',
              'Подобраны',
              stage === 3 ? 'Нет предложения' : 'В подборе',
            ]"
            :key="i"
            :aria-pressed="filter === i"
            @click="filter = i"
          >
            {{ name }}
            <span>{{ [view.items.length, view.count, view.rest][i] }}</span>
          </button>
        </div>
      </div>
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
          <tr v-for="item in rows" :key="item.id">
            <td>{{ item.id }}</td>
            <td>{{ item.clientName }}</td>
            <td>
              <template v-if="item.status === 'matched'"
                ><ArrowRight />{{ item.supplierName
                }}<small>{{ item.supplierSku }}</small></template
              ><span v-else class="waiting"
                ><Clock3 />{{
                  stage === 3
                    ? "Нет предложения"
                    : stage === 0
                      ? "Принято"
                      : "Ожидает подбора"
                }}</span
              >
            </td>
            <td data-label="Количество">{{ item.quantity }} {{ item.unit }}</td>
            <td data-label="Цена за ед.">
              {{
                item.status === "matched" ? money(item.unitPriceKopecks) : "—"
              }}
            </td>
            <td data-label="Сумма">
              {{
                item.status === "matched" ? money(item.lineTotalKopecks) : "—"
              }}
            </td>
            <td data-label="Отгрузка">
              {{ item.shippingEta?.replace("-", "–") || "—" }}
            </td>
          </tr>
        </tbody>
      </table>
      <p class="empty" v-if="!rows.length">В этой группе пока нет товаров.</p>
    </section>
    <section class="payer">
      <h2><Building2 />Плательщик</h2>
      <div>
        <strong>{{ order.payer.name }}</strong>
        <p>ИНН {{ order.payer.inn }} · КПП {{ order.payer.kpp }}</p>
      </div>
      <div>
        {{ order.payer.address }}
        <p>{{ order.payer.email }}</p>
      </div>
    </section>
    <dialog ref="dialog">
      <div class="line">
        <h2>Реквизиты плательщика</h2>
        <button aria-label="Закрыть" @click="dialog.close()"><X /></button>
      </div>
      <h3>{{ order.payer.name }}</h3>
      ИНН {{ order.payer.inn }} · КПП {{ order.payer.kpp }}
      <p>{{ order.payer.address }}</p>
      <p>{{ order.payer.email }}</p>
      <p>{{ order.payer.note }}</p>
    </dialog>
  </main>
</template>
