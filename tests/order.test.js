import test from "node:test";
import assert from "node:assert/strict";
import { snapshot } from "../src/order.js";
import order from "../public/materials/order.json" with { type: "json" };
test("Every price and total agrees with the invoice", () => {
  const v = snapshot(order, 2);
  assert.deepEqual([v.count, v.rest, v.total], [9, 1, 13178600]);
  for (const i of v.items.slice(0, 9))
    assert.equal(i.quantity * i.unitPriceKopecks, i.lineTotalKopecks);
  assert.equal(v.items[9].unitPriceKopecks, null);
});
test("Stage changes never modify the original order", () => {
  for (const s of [0, 1])
    assert.ok(
      snapshot(order, s).items.every(
        (i) => i.unitPriceKopecks == null && !i.supplierName,
      ),
    );
  assert.equal(snapshot(order, 3).items[9].status, "unavailable");
  assert.equal(snapshot(order, 2).items[9].status, "pending");
});
