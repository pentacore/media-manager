import { describe, expect, it } from 'vite-plus/test';
import {
    failureLabel,
    hasSubtitleAuditFollowUps,
    missingLanguagesLabel,
    subtitleAuditFollowUps,
    subtitleAuditPickUrl,
} from '@/lib/subtitleAudit';

const episode = (
    outcome: string,
    failure_reason: string | null = null,
    number = 1,
) => ({ season_number: 1, episode_number: number, outcome, failure_reason });

describe('subtitleAuditPickUrl', () => {
    it('links the series page with the replace dialog query', () => {
        const url = subtitleAuditPickUrl(7, {
            season_number: 2,
            episode_number: 5,
        });

        const parsed = new URL(url, 'http://x');

        expect(parsed.pathname).toBe('/media/series/7');
        expect(parsed.searchParams.get('replace_season')).toBe('2');
        expect(parsed.searchParams.get('replace_episode')).toBe('5');
    });
});

describe('missingLanguagesLabel', () => {
    it('upper-cases and joins the codes', () => {
        expect(missingLanguagesLabel(['eng', 'swe'])).toBe('ENG, SWE');
    });

    it('prints nothing for no codes', () => {
        expect(missingLanguagesLabel([])).toBe('');
    });
});

describe('failureLabel', () => {
    it('words the known reasons', () => {
        expect(failureLabel('replacement_in_flight')).toBe(
            'A replacement is already pending',
        );
        expect(failureLabel('search_expired')).toBe('Search timed out');
    });

    it('falls back to "Search failed"', () => {
        expect(failureLabel('boom')).toBe('Search failed');
        expect(failureLabel(null)).toBe('Search failed');
    });
});

describe('subtitleAuditFollowUps', () => {
    it('splits a batch into what a person still has to handle', () => {
        const manual = episode('manual_pick', null, 1);
        const inFlight = episode('failed', 'replacement_in_flight', 2);
        const episodes = [
            manual,
            inFlight,
            episode('failed', 'search_expired', 3),
            episode('failed', null, 4),
            episode('nothing_found', null, 5),
            episode('replaced', null, 6),
        ];

        const followUps = subtitleAuditFollowUps(episodes);

        expect(followUps.manualPicks).toEqual([manual]);
        expect(followUps.replacementsInFlight).toEqual([inFlight]);
        expect(followUps.nothingFound).toBe(1);
        expect(followUps.failed).toBe(2);
    });

    it('is empty for an empty batch', () => {
        expect(subtitleAuditFollowUps([])).toEqual({
            manualPicks: [],
            replacementsInFlight: [],
            nothingFound: 0,
            failed: 0,
        });
    });
});

describe('hasSubtitleAuditFollowUps', () => {
    it('is true for a manual pick, nothing found or a failure', () => {
        expect(hasSubtitleAuditFollowUps([{ outcome: 'manual_pick' }])).toBe(
            true,
        );
        expect(hasSubtitleAuditFollowUps([{ outcome: 'nothing_found' }])).toBe(
            true,
        );
        expect(hasSubtitleAuditFollowUps([{ outcome: 'failed' }])).toBe(true);
    });

    it('is false when nothing is left over', () => {
        expect(hasSubtitleAuditFollowUps([])).toBe(false);
        expect(hasSubtitleAuditFollowUps([{ outcome: 'replaced' }])).toBe(
            false,
        );
    });
});
