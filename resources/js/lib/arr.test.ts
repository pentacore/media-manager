import { describe, expect, it } from 'vite-plus/test';
import { arrPosterUrl } from '@/lib/arr';

describe('arrPosterUrl', () => {
    it('returns null without images', () => {
        expect(arrPosterUrl([])).toBeNull();
    });

    it('returns null when no image is a poster', () => {
        expect(
            arrPosterUrl([
                { coverType: 'fanart', remoteUrl: 'https://img/fanart.jpg' },
            ]),
        ).toBeNull();
    });

    it('prefers the remote url of the poster', () => {
        expect(
            arrPosterUrl([
                {
                    coverType: 'poster',
                    remoteUrl: 'https://img/remote.jpg',
                    url: '/local.jpg',
                },
            ]),
        ).toBe('https://img/remote.jpg');
    });

    it('falls back to the url when the remote url is missing or null', () => {
        expect(arrPosterUrl([{ coverType: 'poster', url: '/local.jpg' }])).toBe(
            '/local.jpg',
        );
        expect(
            arrPosterUrl([
                { coverType: 'poster', remoteUrl: null, url: '/local.jpg' },
            ]),
        ).toBe('/local.jpg');
    });

    it('returns null for a poster without any url', () => {
        expect(
            arrPosterUrl([{ coverType: 'poster', remoteUrl: null, url: null }]),
        ).toBeNull();
    });

    it('uses the first poster among other cover types', () => {
        expect(
            arrPosterUrl([
                { coverType: 'banner', remoteUrl: 'https://img/banner.jpg' },
                { coverType: 'poster', remoteUrl: 'https://img/first.jpg' },
                { coverType: 'poster', remoteUrl: 'https://img/second.jpg' },
            ]),
        ).toBe('https://img/first.jpg');
    });
});
