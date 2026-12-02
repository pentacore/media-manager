import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import { liveTransport } from '@/lib/liveTransport';

const mocks = vi.hoisted(() => ({
    acquirePrivateChannel: vi.fn(),
    currentSocketId: vi.fn(),
    onConnectionChange: vi.fn(),
}));

vi.mock('@/composables/useWebSocket', () => mocks);

function fakeLease() {
    const lease = {
        listenToAny: vi.fn(() => lease),
        release: vi.fn(),
    };

    return lease;
}

const handler = () => {};

describe('liveTransport.subscribe', () => {
    beforeEach(() => {
        vi.spyOn(console, 'warn').mockImplementation(() => {});
    });

    it('listens on a private channel lease with a leading dot', () => {
        const lease = fakeLease();

        mocks.acquirePrivateChannel.mockReturnValue(lease);

        const unsubscribe = liveTransport.subscribe(
            { type: 'private', name: 'members.1' },
            'MovieUpdated',
            handler,
        );

        expect(mocks.acquirePrivateChannel).toHaveBeenCalledWith('members.1');
        expect(lease.listenToAny).toHaveBeenCalledWith(
            '.MovieUpdated',
            handler,
        );

        unsubscribe();

        expect(lease.release).toHaveBeenCalledOnce();
    });

    it('keeps an event name that already starts with . or \\', () => {
        const lease = fakeLease();

        mocks.acquirePrivateChannel.mockReturnValue(lease);

        const channel = { type: 'private', name: 'members.1' } as const;

        liveTransport.subscribe(channel, '.Custom', handler);
        liveTransport.subscribe(channel, '\\App\\Events\\Full', handler);

        expect(lease.listenToAny).toHaveBeenNthCalledWith(
            1,
            '.Custom',
            handler,
        );
        expect(lease.listenToAny).toHaveBeenNthCalledWith(
            2,
            '\\App\\Events\\Full',
            handler,
        );
    });

    it('warns and returns a no-op for a non-private channel', () => {
        const unsubscribe = liveTransport.subscribe(
            { type: 'public', name: 'news' },
            'Event',
            handler,
        );

        expect(mocks.acquirePrivateChannel).not.toHaveBeenCalled();
        expect(console.warn).toHaveBeenCalledExactlyOnceWith(
            'Live props only support private channels; "news" is public.',
        );
        expect(() => unsubscribe()).not.toThrow();
    });

    it('releases the lease when listen throws, and warns', () => {
        const lease = fakeLease();
        const error = new Error('boom');

        lease.listenToAny.mockImplementation(() => {
            throw error;
        });
        mocks.acquirePrivateChannel.mockReturnValue(lease);

        const unsubscribe = liveTransport.subscribe(
            { type: 'private', name: 'members.1' },
            'Event',
            handler,
        );

        expect(lease.release).toHaveBeenCalledOnce();
        expect(console.warn).toHaveBeenCalledExactlyOnceWith(
            'Could not subscribe to the live channel "members.1".',
            error,
        );
        expect(() => unsubscribe()).not.toThrow();
    });

    it('returns a no-op when acquiring the lease throws', () => {
        const error = new Error('no echo');

        mocks.acquirePrivateChannel.mockImplementation(() => {
            throw error;
        });

        const unsubscribe = liveTransport.subscribe(
            { type: 'private', name: 'members.1' },
            'Event',
            handler,
        );

        expect(console.warn).toHaveBeenCalledExactlyOnceWith(
            'Could not subscribe to the live channel "members.1".',
            error,
        );
        expect(() => unsubscribe()).not.toThrow();
    });

    it('survives a release that also throws', () => {
        const lease = fakeLease();
        const listenError = new Error('boom');
        const releaseError = new Error('release boom');

        lease.listenToAny.mockImplementation(() => {
            throw listenError;
        });
        lease.release.mockImplementation(() => {
            throw releaseError;
        });
        mocks.acquirePrivateChannel.mockReturnValue(lease);

        expect(() =>
            liveTransport.subscribe(
                { type: 'private', name: 'members.1' },
                'Event',
                handler,
            ),
        ).not.toThrow();
        expect(console.warn).toHaveBeenCalledTimes(2);
        expect(console.warn).toHaveBeenNthCalledWith(
            1,
            'Could not release the live channel lease.',
            releaseError,
        );
        expect(console.warn).toHaveBeenNthCalledWith(
            2,
            'Could not subscribe to the live channel "members.1".',
            listenError,
        );
    });
});

describe('liveTransport wiring', () => {
    it('reads the socket id from useWebSocket', () => {
        mocks.currentSocketId.mockReturnValue('abc.123');

        expect(liveTransport.socketId?.()).toBe('abc.123');
    });

    it('forwards status callbacks to onConnectionChange', () => {
        const stop = () => {};
        const callback = () => {};

        mocks.onConnectionChange.mockReturnValue(stop);

        expect(liveTransport.onStatusChange?.(callback)).toBe(stop);
        expect(mocks.onConnectionChange).toHaveBeenCalledWith(callback);
    });
});
