import { computed, ref } from 'vue';

/**
 * Управляет демонстрационными состояниями заявки.
 *
 * @param {import('vue').Ref} order
 */
export function useOrderDemo(order) {
    const selectedStatus = ref('');

    const currentStatus = computed(() => {
        return selectedStatus.value
            || order.value?.processingStatus
            || 'received';
    });

    const displayedOrder = computed(() => {
        if (!order.value) {
            return null;
        }

        const source = order.value;
        const status = currentStatus.value;

        const isEarlyStage = [
            'received',
            'processing',
        ].includes(status);

        const items = source.items.map(item => {
            if (isEarlyStage) {
                return {
                    ...item,
                    supplierName: null,
                    supplierSku: null,
                    unitPriceKopecks: null,
                    lineTotalKopecks: null,
                    shippingEta: null,
                    status: 'pending',
                };
            }

            if (
                status === 'completed'
                && item.status === 'pending'
            ) {
                return {
                    ...item,
                    status: 'unavailable',
                };
            }

            return { ...item };
        });

        const processedCount = items.filter(
            item => item.status === 'matched'
        ).length;

        const totalKopecks = isEarlyStage
            ? null
            : items.reduce((total, item) => {
                return total + (item.lineTotalKopecks ?? 0);
            }, 0);

        return {
            ...source,
            processingStatus: status,
            items,
            processedCount,
            totalCount: items.length,
            totalKopecks,
            invoice: isEarlyStage ? null : source.invoice,
        };
    });

    function changeStatus(status) {
        selectedStatus.value = status;
    }

    return {
        currentStatus,
        displayedOrder,
        changeStatus,
    };
}