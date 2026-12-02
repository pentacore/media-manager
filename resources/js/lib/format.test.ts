import { describe, expect, it } from 'vite-plus/test';
import { formatBytes, formatCount } from '@/lib/format';

const KB = 1024;
const MB = KB ** 2;
const GB = KB ** 3;
const TB = KB ** 4;
const PB = KB ** 5;

describe('formatBytes', () => {
    it('prints zero as 0 B', () => {
        expect(formatBytes(0)).toBe('0 B');
    });

    it('prints whole numbers up to MB', () => {
        expect(formatBytes(1)).toBe('1 B');
        expect(formatBytes(1023)).toBe('1023 B');
        expect(formatBytes(10 * KB)).toBe('10 KB');
        expect(formatBytes(734 * MB)).toBe('734 MB');
    });

    it('prints one decimal from GB up', () => {
        expect(formatBytes(1.5 * GB)).toBe('1.5 GB');
        expect(formatBytes(2 * TB)).toBe('2.0 TB');
        expect(formatBytes(3 * PB)).toBe('3.0 PB');
    });

    it('rolls over to the next unit at 1024', () => {
        expect(formatBytes(KB)).toBe('1 KB');
        expect(formatBytes(MB)).toBe('1 MB');
        expect(formatBytes(GB)).toBe('1.0 GB');
        expect(formatBytes(TB)).toBe('1.0 TB');
    });

    it('moves a value that would round up to 1024 into the next unit', () => {
        expect(formatBytes(1024 * KB - 1)).toBe('1 MB');
        expect(formatBytes(1024 * MB - 1)).toBe('1.0 GB');
        expect(formatBytes(1024 * GB - 1)).toBe('1.0 TB');
    });

    it('stays in PB beyond the largest unit', () => {
        expect(formatBytes(2048 * PB)).toBe('2048.0 PB');
    });

    it('prints a dash for missing, negative or non-numeric values', () => {
        expect(formatBytes(null)).toBe('—');
        expect(formatBytes(undefined)).toBe('—');
        expect(formatBytes(-1)).toBe('—');
        expect(formatBytes('1024')).toBe('—');
        expect(formatBytes(Number.NaN)).toBe('—');
        expect(formatBytes(Number.POSITIVE_INFINITY)).toBe('—');
    });
});

describe('formatCount', () => {
    it('groups thousands the en-US way', () => {
        expect(formatCount(0)).toBe('0');
        expect(formatCount(999)).toBe('999');
        expect(formatCount(1000)).toBe('1,000');
        expect(formatCount(1_250_000)).toBe('1,250,000');
        expect(formatCount(-4200)).toBe('-4,200');
    });

    it('keeps up to three decimals', () => {
        expect(formatCount(1250.5)).toBe('1,250.5');
        expect(formatCount(0.12345)).toBe('0.123');
    });

    it('parses a numeric string', () => {
        expect(formatCount('1250000')).toBe('1,250,000');
        expect(formatCount('12.5')).toBe('12.5');
    });

    it('prints a dash for missing, non-numeric or non-finite values', () => {
        expect(formatCount(null)).toBe('—');
        expect(formatCount(undefined)).toBe('—');
        expect(formatCount('')).toBe('—');
        expect(formatCount('abc')).toBe('—');
        expect(formatCount(Number.NaN)).toBe('—');
        expect(formatCount(Number.POSITIVE_INFINITY)).toBe('—');
        expect(formatCount({})).toBe('—');
    });
});
