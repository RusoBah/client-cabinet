/**
 * Преобразует сумму из копеек в денежный формат.
 *
 * @param {number|null} kopecks
 * @param {string} currency
 * @returns {string}
 */
export function formatMoney(kopecks, currency = 'RUB') {
    if (kopecks == null) {
        return '—';
    }

    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency,
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    }).format(kopecks / 100);
}