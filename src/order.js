export const steps = [
  "Заявка принята",
  "Подбор товаров",
  "Частичный подбор",
  "Итоговое предложение",
];
export const money = (value) =>
  new Intl.NumberFormat("ru-RU", {
    style: "currency",
    currency: "RUB",
    minimumFractionDigits: 0,
  }).format(value / 100);
export function snapshot(order, stage) {
  const items = order.items.map((item) => {
    if (stage < 2)
      return {
        id: item.id,
        clientName: item.clientName,
        quantity: item.quantity,
        unit: item.unit,
        status: "pending",
      };
    if (stage === 3 && item.status === "pending")
      return { ...item, status: "unavailable" };
    return item;
  });
  const matched = items.filter((i) => i.status === "matched");
  const total = matched.reduce(
    (sum, i) => sum + i.quantity * i.unitPriceKopecks,
    0,
  );
  return {
    items,
    total,
    count: matched.length,
    rest: items.length - matched.length,
  };
}
