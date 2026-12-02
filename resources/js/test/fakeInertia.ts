import { reactive } from 'vue';

type FakePage = {
    props: Record<string, unknown>;
    url: string;
    component: string;
};

const page = reactive<FakePage>({ props: {}, url: '/', component: '' });

/** In-memory stand-in for the parts of `@inertiajs/vue3` the composables use. */
export const fakeInertia = {
    setPage(next: {
        props?: Record<string, unknown>;
        url?: string;
        component?: string;
    }): void {
        page.props = next.props ?? {};
        page.url = next.url ?? '/';
        page.component = next.component ?? '';
    },
    reset(): void {
        page.props = {};
        page.url = '/';
        page.component = '';
    },
};

/** For `vi.mock('@inertiajs/vue3', async () => (await import('@/test/fakeInertia')).fakeInertiaModule())`. */
export function fakeInertiaModule() {
    return {
        usePage: () => page,
    };
}
