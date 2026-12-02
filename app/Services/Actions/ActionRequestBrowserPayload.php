<?php

declare(strict_types=1);

namespace App\Services\Actions;

use App\Ai\Decision\SecondOpinionPolicy;
use App\Models\ActionRequest;

final readonly class ActionRequestBrowserPayload
{
    /**
     * @return array<string, mixed>
     */
    public function for(ActionRequest $actionRequest): array
    {
        if ($actionRequest->type === 'grab_release') {
            return $this->withoutReleaseGuid($actionRequest->payload);
        }

        if ($actionRequest->type !== 'replace_media_file') {
            return $actionRequest->payload;
        }

        $payload = [
            'title' => $this->boundedString($actionRequest, 'title', 300),
            'detail' => $this->boundedString($actionRequest, 'detail', 1_000),
            'service' => $this->boundedString($actionRequest, 'service', 50),
            'scope' => $this->boundedString($actionRequest, 'scope', 100),
            'required_languages' => $this->boundedStringList($actionRequest, 'required_languages', 20, 50),
            'confidence' => $this->safeConfidence($actionRequest),
            'matched_rules' => $this->safeMatchedRules($actionRequest),
            'selection_mode' => $this->boundedString($actionRequest, 'selection_mode', 100),
            'agent_rationale' => $this->boundedString($actionRequest, 'agent_rationale', 1_000),
            'original_history_id' => $this->integer($actionRequest, 'original_history_id'),
            'subtitle_case_id' => $this->integer($actionRequest, 'subtitle_case_id'),
            'affected_file_count' => $this->affectedFileCount($actionRequest),
            'season_pack' => $this->candidateIsSeasonPack($actionRequest),
        ];

        return array_filter(
            $payload,
            static fn (mixed $value): bool => $value !== null,
        );
    }

    /**
     * The approval card's description fields, shared by the resource and the
     * ActionRequestCreated broadcast. Legacy rows (created before descriptions
     * existed) return nulls and let the page fall back to payload keys.
     *
     * @return array{title: string|null, description: string|null, details: list<array{label: string, value: string}>, description_verified: bool, agent_rationale: string|null, second_opinion: array{engine: 'llm'|'jev', mode: 'hold'|'reject', agrees: bool, failed: bool, confidence: float|int|null, reason: string|null, override_event: string|null}|array{skipped: true, override_event: string|null}|null}
     */
    public function description(ActionRequest $actionRequest): array
    {
        $rationale = $actionRequest->payload['agent_rationale'] ?? null;
        // Rows from before descriptions existed hold anything in `details`.
        /** @var list<mixed> $storedDetails */
        $storedDetails = $actionRequest->details ?? [];

        return [
            'title' => $actionRequest->title,
            'description' => $actionRequest->description,
            'details' => array_values(array_filter(
                $storedDetails,
                static fn (mixed $detail): bool => is_array($detail) && is_string($detail['label'] ?? null) && is_string($detail['value'] ?? null),
            )),
            'description_verified' => $actionRequest->description_verified,
            'agent_rationale' => is_string($rationale) && $rationale !== '' ? mb_substr($rationale, 0, 1_000) : null,
            'second_opinion' => $this->secondOpinion($actionRequest),
        ];
    }

    /**
     * The stored verdict without the provider and model, with the reason
     * bounded like the rationale; `{skipped: true, override_event}` when the
     * event's Off skipped the check. Null when no second opinion ran.
     *
     * @return array{engine: 'llm'|'jev', mode: 'hold'|'reject', agrees: bool, failed: bool, confidence: float|int|null, reason: string|null, override_event: string|null}|array{skipped: true, override_event: string|null}|null
     */
    private function secondOpinion(ActionRequest $actionRequest): ?array
    {
        $secondOpinion = $actionRequest->second_opinion;
        $eventKey = $secondOpinion['event_key'] ?? null;
        $overrideEvent = is_string($eventKey) && $eventKey !== '' ? mb_substr($eventKey, 0, 120) : null;

        if (SecondOpinionPolicy::isSkipMarker($secondOpinion)) {
            return ['skipped' => true, 'override_event' => $overrideEvent];
        }

        if (! is_array($secondOpinion) || ! is_bool($secondOpinion['agrees'] ?? null)) {
            return null;
        }

        $confidence = $secondOpinion['confidence'] ?? null;
        $reason = $secondOpinion['reason'] ?? null;

        return [
            'engine' => ($secondOpinion['engine'] ?? null) === 'jev' ? 'jev' : 'llm',
            'mode' => ($secondOpinion['mode'] ?? null) === 'reject' ? 'reject' : 'hold',
            'agrees' => $secondOpinion['agrees'],
            'failed' => ($secondOpinion['failed'] ?? false) === true,
            'confidence' => is_int($confidence) || is_float($confidence) ? $confidence : null,
            'reason' => is_string($reason) && $reason !== '' ? mb_substr($reason, 0, 500) : null,
            'override_event' => $overrideEvent,
        ];
    }

    /**
     * The part of an action's result anyone on the members.actions channel
     * may read: the outcome flag, the reason code and the reviewer's
     * rejection reason (written for the requester). The failure message,
     * exception class and indeterminate flag stay admin-only: only
     * ActionRequestResource sends an admin the full result. Null while
     * nothing is recorded (pending, approved, or cleared by a retry).
     *
     * @return array{success: mixed, reason: mixed, rejection_reason: string|null}|null
     */
    public function safeResult(ActionRequest $actionRequest): ?array
    {
        $result = $actionRequest->result;

        if ($result === null) {
            return null;
        }

        $rejectionReason = $result['rejection_reason'] ?? null;

        return [
            'success' => $result['success'] ?? null,
            'reason' => $result['reason'] ?? null,
            'rejection_reason' => is_string($rejectionReason) ? $rejectionReason : null,
        ];
    }

    /**
     * A release guid can carry a private tracker passkey, so a grab request's
     * payload reaches the browser without it — top level or inside the
     * release facts. The executor still reads it from the stored payload.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function withoutReleaseGuid(array $payload): array
    {
        unset($payload['guid']);

        if (is_array($payload['release'] ?? null)) {
            unset($payload['release']['guid']);
        }

        return $payload;
    }

    private function boundedString(ActionRequest $actionRequest, string $key, int $length): ?string
    {
        $value = $actionRequest->payload[$key] ?? null;

        return is_string($value) ? mb_substr($value, 0, $length) : null;
    }

    /**
     * @return list<string>
     */
    private function boundedStringList(
        ActionRequest $actionRequest,
        string $key,
        int $count,
        int $length,
    ): array {
        $values = $actionRequest->payload[$key] ?? null;

        if (! is_array($values)) {
            return [];
        }

        return array_values(array_map(
            static fn (string $value): string => mb_substr($value, 0, $length),
            array_slice(array_filter($values, is_string(...)), 0, $count),
        ));
    }

    /**
     * @return list<string>
     */
    private function safeMatchedRules(ActionRequest $actionRequest): array
    {
        $rules = $actionRequest->payload['matched_rules'] ?? null;

        if (! is_array($rules)) {
            return [];
        }

        $ruleNames = [];

        foreach ($rules as $rule) {
            $ruleName = is_string($rule)
                ? $rule
                : (is_array($rule) && is_string($rule['name'] ?? null) ? $rule['name'] : null);

            if ($ruleName === null) {
                continue;
            }

            if ($ruleName === '') {
                continue;
            }

            $ruleNames[] = mb_substr($ruleName, 0, 200);

            if (count($ruleNames) === 20) {
                break;
            }
        }

        return $ruleNames;
    }

    private function safeConfidence(ActionRequest $actionRequest): int|float|null
    {
        $confidence = $actionRequest->payload['confidence'] ?? null;

        return is_int($confidence) || is_float($confidence)
            ? max(0, min(100, $confidence))
            : null;
    }

    private function integer(ActionRequest $actionRequest, string $key): ?int
    {
        $value = $actionRequest->payload[$key] ?? null;

        return is_int($value) ? $value : null;
    }

    private function affectedFileCount(ActionRequest $actionRequest): int
    {
        $target = $actionRequest->payload['target'] ?? null;

        if (! is_array($target)) {
            return 0;
        }

        $fileIds = $target['episode_file_ids'] ?? $target['movie_file_ids'] ?? null;

        return is_array($fileIds) ? count($fileIds) : 0;
    }

    private function candidateIsSeasonPack(ActionRequest $actionRequest): bool
    {
        $candidate = $actionRequest->payload['candidate'] ?? null;

        return is_array($candidate) && ($candidate['season_pack'] ?? false) === true;
    }
}
