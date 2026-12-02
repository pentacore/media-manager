import { describe, expect, it } from 'vite-plus/test';
import { dayKey, monthGrid, shiftMonth, utcDateKey } from '@/lib/calendar';

describe('dayKey', () => {
    it('uses the calendar day of the given timezone', () => {
        const iso = '2026-03-01T23:30:00Z';

        expect(dayKey(iso, 'UTC')).toBe('2026-03-01');
        expect(dayKey(iso, 'America/New_York')).toBe('2026-03-01');
        expect(dayKey(iso, 'Asia/Tokyo')).toBe('2026-03-02');
    });

    it('moves a midnight UTC instant to the previous day west of UTC', () => {
        expect(dayKey('2026-03-01T00:00:00Z', 'America/Los_Angeles')).toBe(
            '2026-02-28',
        );
    });

    it('zero-pads month and day', () => {
        expect(dayKey('2026-01-05T12:00:00Z', 'UTC')).toBe('2026-01-05');
    });

    it('follows daylight saving time', () => {
        // New York is UTC-5 in winter and UTC-4 in summer.
        expect(dayKey('2026-01-15T04:30:00Z', 'America/New_York')).toBe(
            '2026-01-14',
        );
        expect(dayKey('2026-07-15T04:30:00Z', 'America/New_York')).toBe(
            '2026-07-15',
        );
    });
});

describe('utcDateKey', () => {
    it('takes the date part without converting timezones', () => {
        expect(utcDateKey('2026-03-01T00:00:00Z')).toBe('2026-03-01');
        expect(utcDateKey('2026-03-01T23:59:59Z')).toBe('2026-03-01');
        expect(utcDateKey('2026-03-01')).toBe('2026-03-01');
    });
});

describe('monthGrid', () => {
    it('lays out whole weeks that start on the given weekday', () => {
        const sunday = monthGrid('2026-03', 0);
        const monday = monthGrid('2026-03', 1);

        // 2026-03-01 is a Sunday.
        expect(sunday[0][0]).toBe('2026-03-01');
        expect(monday[0][0]).toBe('2026-02-23');

        for (const week of [...sunday, ...monday]) {
            expect(week).toHaveLength(7);
        }
    });

    it('pads the last week with days of the next month', () => {
        const grid = monthGrid('2026-03', 0);

        expect(grid).toHaveLength(5);
        expect(grid[4]).toEqual([
            '2026-03-29',
            '2026-03-30',
            '2026-03-31',
            '2026-04-01',
            '2026-04-02',
            '2026-04-03',
            '2026-04-04',
        ]);
    });

    it('needs only four weeks for a February that fills them exactly', () => {
        // 2026-02-01 is a Sunday and the month has 28 days.
        const grid = monthGrid('2026-02', 0);

        expect(grid).toHaveLength(4);
        expect(grid[0][0]).toBe('2026-02-01');
        expect(grid[3][6]).toBe('2026-02-28');
    });

    it('needs a fifth week when the month starts late in the week', () => {
        const grid = monthGrid('2026-02', 1);

        expect(grid).toHaveLength(5);
        expect(grid[0][0]).toBe('2026-01-26');
        expect(grid[4][6]).toBe('2026-03-01');
    });

    it('can span six weeks', () => {
        // 2026-08-01 is a Saturday, 31 days.
        const grid = monthGrid('2026-08', 0);

        expect(grid).toHaveLength(6);
        expect(grid[0][0]).toBe('2026-07-26');
        expect(grid[5][6]).toBe('2026-09-05');
    });

    it('crosses the year boundary', () => {
        const grid = monthGrid('2026-01', 0);

        expect(grid[0][0]).toBe('2025-12-28');
        expect(grid.flat()).toContain('2026-01-31');
    });

    it('is contiguous and covers every day of the month once', () => {
        const days = monthGrid('2024-02', 1).flat();

        expect(days).toContain('2024-02-29');

        for (let index = 1; index < days.length; index++) {
            const gap =
                (Date.parse(days[index]) - Date.parse(days[index - 1])) /
                86_400_000;

            expect(gap).toBe(1);
        }
    });
});

describe('shiftMonth', () => {
    it('moves forward and backward by whole months', () => {
        expect(shiftMonth('2026-03', 1)).toBe('2026-04');
        expect(shiftMonth('2026-03', -1)).toBe('2026-02');
        expect(shiftMonth('2026-03', 0)).toBe('2026-03');
    });

    it('rolls over the year boundary', () => {
        expect(shiftMonth('2026-12', 1)).toBe('2027-01');
        expect(shiftMonth('2026-01', -1)).toBe('2025-12');
    });

    it('shifts by more than a year', () => {
        expect(shiftMonth('2026-03', 14)).toBe('2027-05');
        expect(shiftMonth('2026-03', -15)).toBe('2024-12');
    });
});
