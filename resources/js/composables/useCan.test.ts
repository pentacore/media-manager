import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import { computed } from 'vue';
import { useCan } from '@/composables/useCan';
import { fakeInertia } from '@/test/fakeInertia';

vi.mock('@inertiajs/vue3', async () =>
    (await import('@/test/fakeInertia')).fakeInertiaModule(),
);

function pageWith(can: Record<string, boolean> | undefined) {
    return { props: { auth: { can } } };
}

describe('useCan', () => {
    beforeEach(() => {
        fakeInertia.reset();
    });

    it('is true for a granted ability', () => {
        fakeInertia.setPage(pageWith({ admin: true }));

        expect(useCan().can('admin')).toBe(true);
    });

    it('is false for a missing one', () => {
        fakeInertia.setPage(pageWith({ admin: true }));

        expect(useCan().can('manage_users' as never)).toBe(false);
    });

    it('is false for an explicitly denied ability', () => {
        fakeInertia.setPage(pageWith({ admin: false }));

        expect(useCan().can('admin')).toBe(false);
    });

    it('is false when the page carries no abilities', () => {
        fakeInertia.setPage(pageWith(undefined));

        expect(useCan().can('admin')).toBe(false);
    });

    it('reacts to a page change', () => {
        fakeInertia.setPage(pageWith({ admin: false }));

        const { can, isAdmin } = useCan();
        const allowed = computed(() => can('admin'));

        expect(allowed.value).toBe(false);
        expect(isAdmin.value).toBe(false);

        fakeInertia.setPage(pageWith({ admin: true }));

        expect(allowed.value).toBe(true);
        expect(isAdmin.value).toBe(true);
    });
});
