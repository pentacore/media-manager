import { describe, expect, it } from 'vite-plus/test';
import { agentDecisionVariant } from '@/lib/agentDecision';

describe('agentDecisionVariant', () => {
    it.each([
        ['completed', 'ok'],
        ['failed', 'danger'],
        ['resolved_by_classifier', 'info'],
    ])('maps %s to %s', (status, variant) => {
        expect(agentDecisionVariant(status)).toBe(variant);
    });

    it.each(['pending', 'running', '', 'COMPLETED'])(
        'maps %j to the default variant',
        (status) => {
            expect(agentDecisionVariant(status)).toBe('default');
        },
    );
});
