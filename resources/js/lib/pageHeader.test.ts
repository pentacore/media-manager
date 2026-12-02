import { beforeEach, describe, expect, it } from 'vite-plus/test';
import {
    focusedMenuTrigger,
    returnFocusTo,
    returnFocusToMoreButton,
    returnFocusToPageHeaderMenu,
} from '@/lib/pageHeader';

/** jsdom has no layout: give an element a box (or none) by faking getClientRects. */
function setBox(element: HTMLElement, hasBox: boolean): void {
    element.getClientRects = () =>
        (hasBox ? [{}] : []) as unknown as DOMRectList;
}

function button(id: string, hasBox = true): HTMLButtonElement {
    const element = document.createElement('button');

    element.id = id;
    setBox(element, hasBox);
    document.body.append(element);

    return element;
}

beforeEach(() => {
    document.body.innerHTML = '';
});

describe('returnFocusTo', () => {
    it('focuses the element and cancels the default restore', () => {
        const target = button('target');
        const event = new Event('focus', { cancelable: true });

        returnFocusTo(event, target);

        expect(document.activeElement).toBe(target);
        expect(event.defaultPrevented).toBe(true);
    });

    it('leaves the default restore for a missing element', () => {
        const event = new Event('focus', { cancelable: true });

        returnFocusTo(event, null);

        expect(event.defaultPrevented).toBe(false);
    });

    it('leaves the default restore for an element with no box', () => {
        const target = button('target', false);
        const event = new Event('focus', { cancelable: true });

        returnFocusTo(event, target);

        expect(document.activeElement).not.toBe(target);
        expect(event.defaultPrevented).toBe(false);
    });

    it('leaves the default restore for a detached element', () => {
        const target = button('target');
        const event = new Event('focus', { cancelable: true });

        target.remove();
        returnFocusTo(event, target);

        expect(event.defaultPrevented).toBe(false);
    });
});

describe('returnFocusToMoreButton', () => {
    it('does nothing while the trigger has a box (desktop)', () => {
        button('trigger');
        const more = button('more');
        const event = new Event('focus', { cancelable: true });

        returnFocusToMoreButton(event, '#trigger', '#more');

        expect(document.activeElement).not.toBe(more);
        expect(event.defaultPrevented).toBe(false);
    });

    it('focuses the more button when the trigger has no box (phone)', () => {
        button('trigger', false);
        const more = button('more');
        const event = new Event('focus', { cancelable: true });

        returnFocusToMoreButton(event, '#trigger', '#more');

        expect(document.activeElement).toBe(more);
        expect(event.defaultPrevented).toBe(true);
    });

    it('focuses the more button when there is no trigger', () => {
        const more = button('more');
        const event = new Event('focus', { cancelable: true });

        returnFocusToMoreButton(event, '#trigger', '#more');

        expect(document.activeElement).toBe(more);
    });
});

describe('returnFocusToPageHeaderMenu', () => {
    it('returns focus to the page header more button', () => {
        button('trigger', false);
        const more = document.createElement('button');

        more.setAttribute('data-page-header-more', '');
        setBox(more, true);
        document.body.append(more);

        returnFocusToPageHeaderMenu(
            new Event('focus', { cancelable: true }),
            '#trigger',
        );

        expect(document.activeElement).toBe(more);
    });
});

describe('focusedMenuTrigger', () => {
    it('finds the trigger that labels the focused menu', () => {
        button('menu-trigger');
        document.body.insertAdjacentHTML(
            'beforeend',
            '<div role="menu" aria-labelledby="menu-trigger"><button id="item">Item</button></div>',
        );
        document.getElementById('item')?.focus();

        expect(focusedMenuTrigger()).toBe(
            document.getElementById('menu-trigger'),
        );
    });

    it('is null when focus is outside a menu', () => {
        button('other').focus();

        expect(focusedMenuTrigger()).toBeNull();
    });

    it('is null when the menu has no label', () => {
        document.body.insertAdjacentHTML(
            'beforeend',
            '<div role="menu"><button id="item">Item</button></div>',
        );
        document.getElementById('item')?.focus();

        expect(focusedMenuTrigger()).toBeNull();
    });
});
