import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import { toast } from 'vue-sonner';
import {
    BULK_MAX_ITEMS,
    focusAfterBulk,
    focusPageHeading,
    returnFocusToBulkMenu,
    rowMenuFocusKeeper,
    submitBulk,
} from '@/lib/bulk';
import { NETWORK_ERROR_MESSAGE } from '@/lib/http';
import type { BulkSummary } from '@/types';

vi.mock('vue-sonner', () => ({
    toast: { success: vi.fn(), info: vi.fn(), error: vi.fn() },
}));

function summary(overrides: Partial<BulkSummary> = {}): BulkSummary {
    return {
        started: 3,
        queued: 0,
        skipped: 0,
        failed: [],
        toast: { type: 'success', message: 'Started 3.' },
        ...overrides,
    };
}

function jsonResponse(body: unknown, status = 200): Response {
    return new Response(JSON.stringify(body), {
        status,
        headers: { 'Content-Type': 'application/json' },
    });
}

/** jsdom has no layout: give an element a box by faking getClientRects. */
function withBox<T extends HTMLElement>(element: T): T {
    element.getClientRects = () => [{}] as unknown as DOMRectList;

    return element;
}

beforeEach(() => {
    document.body.innerHTML = '';
});

describe('BULK_MAX_ITEMS', () => {
    it('mirrors the server limit', () => {
        expect(BULK_MAX_ITEMS).toBe(100);
    });
});

describe('submitBulk', () => {
    it('posts the body as JSON and toasts a full success', async () => {
        const result = summary();
        const fetchMock = vi.fn().mockResolvedValue(jsonResponse(result));

        vi.stubGlobal('fetch', fetchMock);

        const returned = await submitBulk('/bulk/start', { ids: [1, 2, 3] });

        expect(returned).toEqual(result);

        const [url, init] = fetchMock.mock.calls[0] as [string, RequestInit];

        expect(url).toBe('/bulk/start');
        expect(init.method).toBe('post');
        expect(JSON.parse(init.body as string)).toEqual({ ids: [1, 2, 3] });
        expect(toast.success).toHaveBeenCalledWith('Started 3.');
        expect(toast.error).not.toHaveBeenCalled();
    });

    it('returns a partial result and toasts it by its type', async () => {
        const result = summary({
            started: 1,
            skipped: 1,
            failed: [{ id: 2, title: 'Two', reason: 'Pinned' }],
            toast: { type: 'info', message: 'Started 1, skipped 1, failed 1.' },
        });

        vi.stubGlobal('fetch', vi.fn().mockResolvedValue(jsonResponse(result)));

        expect(await submitBulk('/bulk/start', { ids: [1, 2, 3] })).toEqual(
            result,
        );
        expect(toast.info).toHaveBeenCalledWith(
            'Started 1, skipped 1, failed 1.',
        );
        expect(toast.success).not.toHaveBeenCalled();
    });

    it('toasts an error summary as an error', async () => {
        const result = summary({
            started: 0,
            toast: { type: 'error', message: 'Nothing started.' },
        });

        vi.stubGlobal('fetch', vi.fn().mockResolvedValue(jsonResponse(result)));

        await submitBulk('/bulk/start', { ids: [1] });

        expect(toast.error).toHaveBeenCalledWith('Nothing started.');
    });

    it('toasts the server message and resolves null on an HTTP error', async () => {
        vi.stubGlobal(
            'fetch',
            vi
                .fn()
                .mockResolvedValue(
                    jsonResponse({ message: 'Too many items.' }, 422),
                ),
        );

        expect(await submitBulk('/bulk/start', { ids: [] })).toBeNull();
        expect(toast.error).toHaveBeenCalledWith('Too many items.');
    });

    it('falls back to the status when the error has no message', async () => {
        vi.stubGlobal(
            'fetch',
            vi.fn().mockResolvedValue(new Response('nope', { status: 500 })),
        );

        expect(await submitBulk('/bulk/start', {})).toBeNull();
        expect(toast.error).toHaveBeenCalledWith('Request failed (500)');
    });

    it('toasts the network message when the request never arrives', async () => {
        vi.stubGlobal(
            'fetch',
            vi.fn().mockRejectedValue(new TypeError('Failed to fetch')),
        );

        expect(await submitBulk('/bulk/start', {})).toBeNull();
        expect(toast.error).toHaveBeenCalledWith(NETWORK_ERROR_MESSAGE);
    });
});

describe('focusPageHeading', () => {
    it('makes the h1 focusable and focuses it', () => {
        document.body.innerHTML = '<h1>Title</h1>';

        focusPageHeading();

        const heading = document.querySelector('h1');

        expect(heading?.getAttribute('tabindex')).toBe('-1');
        expect(document.activeElement).toBe(heading);
    });

    it('keeps an existing tabindex', () => {
        document.body.innerHTML = '<h1 tabindex="0">Title</h1>';

        focusPageHeading();

        expect(document.querySelector('h1')?.getAttribute('tabindex')).toBe(
            '0',
        );
    });

    it('does nothing without an h1', () => {
        expect(() => focusPageHeading()).not.toThrow();
        expect(document.activeElement).toBe(document.body);
    });
});

describe('focusAfterBulk', () => {
    it('focuses the visible select-all button', async () => {
        document.body.innerHTML =
            '<h1>Title</h1><div data-bulk-select-all><button id="all">All</button></div>';
        withBox(document.getElementById('all') as HTMLElement);

        focusAfterBulk();
        await vi.waitFor(() => expect(document.activeElement?.id).toBe('all'));
    });

    it('falls back to the heading when select-all has no box', async () => {
        document.body.innerHTML =
            '<h1>Title</h1><div data-bulk-select-all><button id="all">All</button></div>';

        focusAfterBulk();
        await vi.waitFor(() =>
            expect(document.activeElement).toBe(document.querySelector('h1')),
        );
    });

    it('leaves focus the user already moved elsewhere', async () => {
        document.body.innerHTML =
            '<h1>Title</h1><input id="field"><div data-bulk-select-all><button id="all">All</button></div>';
        withBox(document.getElementById('all') as HTMLElement);
        document.getElementById('field')?.focus();

        focusAfterBulk();
        await new Promise((resolve) => setTimeout(resolve, 10));

        expect(document.activeElement?.id).toBe('field');
    });

    it('waits for a closing dialog to leave the DOM first', async () => {
        document.body.innerHTML =
            '<h1>Title</h1><div role="dialog"><button id="inside">x</button></div>';
        document.getElementById('inside')?.focus();

        focusAfterBulk();
        await new Promise((resolve) => setTimeout(resolve, 20));

        expect(document.activeElement?.id).toBe('inside');

        document.querySelector('[role="dialog"]')?.remove();
        (document.body as HTMLElement).focus();

        await vi.waitFor(() =>
            expect(document.activeElement).toBe(document.querySelector('h1')),
        );
    });
});

describe('rowMenuFocusKeeper', () => {
    function rows(count: number): HTMLElement[] {
        document.body.innerHTML = `<h1>Title</h1>${Array.from(
            { length: count },
            (_, i) => `<button class="row" id="row-${i}">${i}</button>`,
        ).join('')}`;

        return Array.from(document.querySelectorAll<HTMLElement>('.row')).map(
            withBox,
        );
    }

    it('focuses the next row after the row was removed', async () => {
        const [, second] = rows(3);
        const restore = rowMenuFocusKeeper(second, '.row');

        second.remove();
        restore();

        await vi.waitFor(() =>
            expect(document.activeElement?.id).toBe('row-2'),
        );
    });

    it('focuses the new last row when the last one was removed', async () => {
        const list = rows(2);
        const restore = rowMenuFocusKeeper(list[1], '.row');

        list[1].remove();
        restore();

        await vi.waitFor(() =>
            expect(document.activeElement?.id).toBe('row-0'),
        );
    });

    it('focuses the page heading when no row is left', async () => {
        const [only] = rows(1);
        const restore = rowMenuFocusKeeper(only, '.row');

        only.remove();
        restore();

        await vi.waitFor(() =>
            expect(document.activeElement).toBe(document.querySelector('h1')),
        );
    });

    it('goes to the heading when there was no trigger', async () => {
        rows(2);
        const restore = rowMenuFocusKeeper(null, '.row');

        restore();

        await vi.waitFor(() =>
            expect(document.activeElement).toBe(document.querySelector('h1')),
        );
    });
});

describe('returnFocusToBulkMenu', () => {
    it('sends focus to the bulk bar more button on a phone', () => {
        document.body.innerHTML =
            '<button id="trigger"></button><button id="more" data-bulk-more></button>';
        withBox(document.getElementById('more') as HTMLElement);
        const event = new Event('focus', { cancelable: true });

        returnFocusToBulkMenu(event, '#trigger');

        expect(document.activeElement?.id).toBe('more');
        expect(event.defaultPrevented).toBe(true);
    });
});
