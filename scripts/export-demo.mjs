import { cp, mkdir, readFile, writeFile } from 'node:fs/promises';
import assert from 'node:assert/strict';

const base = new URL(process.argv[2] ?? 'http://127.0.0.1:8081');
const output = 'dist';
const fixture = 'backend/database/seeders/fixtures';
const orderPath = '/api/orders/853933';

async function request(path) {
    const response = await fetch(new URL(path, base));
    assert.equal(response.status, 200, path);
    return response;
}

const order = await (await request(orderPath)).json();
assert.equal(order.number, '853933');
assert.equal(order.items.length, 10);
assert.equal(order.processedCount, 9);
assert.equal(order.totalKopecks, 13178600);
assert.equal(order.items[9].unitPriceKopecks, null);
assert.equal(order.invoice.number, 'DEMO-853933');
assert.equal(order.invoice.totalKopecks, order.totalKopecks);

const pdf = await request(order.invoice.downloadUrl);
assert.match(pdf.headers.get('content-type'), /application\/pdf/);
const bytes = Buffer.from(await pdf.arrayBuffer());
assert.deepEqual(bytes, await readFile(fixture + '/invoice-demo.pdf'));
order.invoice.downloadUrl = './DEMO-853933.pdf';

const page = await (await request('/')).text();
const html = page
    .replaceAll(base.origin + '/build/', './build/')
    .replaceAll('="/build/', '="./build/')
    .replace('id="app"', 'id="app" data-order-url="./order.json"');
assert.match(html, /data-order-url=/);
assert.match(html, /src="\.\/build\/assets\//);
assert.match(html, /href="\.\/build\/assets\/.*\.css"/);
assert.ok(!html.includes('127.0.0.1'));

await mkdir(output);
await cp('backend/public/build', output + '/build', { recursive: true });
await writeFile(output + '/index.html', html);
await writeFile(output + '/order.json', JSON.stringify(order));
await writeFile(output + '/DEMO-853933.pdf', bytes);
console.log('Verified and exported order 853933 and PDF.');
