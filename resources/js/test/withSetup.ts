import { mount } from '@vue/test-utils';
import { defineComponent } from 'vue';

/**
 * Runs a composable inside a mounted component's `setup()`, so lifecycle
 * hooks (`onUnmounted`, watchers) behave as they do in a page. The component
 * renders nothing.
 */
export function withSetup<T>(composable: () => T): {
    result: T;
    unmount: () => void;
} {
    let result!: T;

    const wrapper = mount(
        defineComponent({
            setup() {
                result = composable();

                return () => null;
            },
        }),
    );

    return { result, unmount: () => wrapper.unmount() };
}
