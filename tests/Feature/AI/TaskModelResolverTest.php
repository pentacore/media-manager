<?php

declare(strict_types=1);

use App\Ai\ChatTurnContext;
use App\Ai\TaskModelResolver;
use App\Enums\AiReasoningLevel;
use App\Enums\AiTask;
use App\Models\AiTaskModel;

beforeEach(function (): void {
    config()->set('ai.default', 'openai');
    config()->set('mediamanager.ai.model', 'gpt-config-chat');
    config()->set('mediamanager.ai.title_model', 'gpt-config-title');
    config()->set('mediamanager.ai.advisor_reasoning_level');
    config()->set('mediamanager.ai.pricing.updater_model', '');
    config()->set('mediamanager.ai.sub_agent_model', '');
    config()->set('mediamanager.decision_agent.model', '');
    config()->set('mediamanager.decision_agent.reasoning_level', '');
});

function resolver(): TaskModelResolver
{
    $taskModelResolver = resolve(TaskModelResolver::class);
    $taskModelResolver->flush();

    return $taskModelResolver;
}

test('with no rows chat falls back to config and provider default reasoning', function (): void {
    $resolvedSelection = resolver()->resolve(AiTask::Chat);

    expect($resolvedSelection->provider)->toBe('openai')
        ->and($resolvedSelection->model)->toBe('gpt-config-chat')
        ->and($resolvedSelection->reasoning)->toBe(AiReasoningLevel::ProviderDefault);
});

test('the chat row wins over config, field by field', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('anthropic', 'claude-sonnet-5-5')->create();

    $resolvedSelection = resolver()->resolve(AiTask::Chat);

    expect($resolvedSelection->provider)->toBe('anthropic')
        ->and($resolvedSelection->model)->toBe('claude-sonnet-5-5')
        ->and($resolvedSelection->reasoning)->toBe(AiReasoningLevel::ProviderDefault);
});

test('a conversation override replaces the chat model and reasoning', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->reasoning(AiReasoningLevel::Medium)->create();
    resolve(ChatTurnContext::class)->apply('anthropic', 'claude-opus-5-5', AiReasoningLevel::High);

    $resolvedSelection = resolver()->resolve(AiTask::Chat);

    expect([$resolvedSelection->provider, $resolvedSelection->model, $resolvedSelection->reasoning])
        ->toBe(['anthropic', 'claude-opus-5-5', AiReasoningLevel::High]);
});

test('a reasoning-only conversation override keeps the chat model', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->reasoning(AiReasoningLevel::Medium)->create();
    resolve(ChatTurnContext::class)->apply(null, null, AiReasoningLevel::None);

    $resolvedSelection = resolver()->resolve(AiTask::Chat);

    expect([$resolvedSelection->model, $resolvedSelection->reasoning])->toBe(['gpt-5.6-luna', AiReasoningLevel::None]);
});

test('sub-agents take the conversation reasoning but not its model', function (AiTask $aiTask): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();
    resolve(ChatTurnContext::class)->apply('anthropic', 'claude-opus-5-5', AiReasoningLevel::High);

    $resolvedSelection = resolver()->resolve($aiTask);

    expect([$resolvedSelection->provider, $resolvedSelection->model, $resolvedSelection->reasoning])
        ->toBe(['openai', 'gpt-5.6-luna', AiReasoningLevel::High]);
})->with([AiTask::FileInspector, AiTask::StuckDownloadInvestigator]);

test('sub-agents use their own row model and reasoning without an override', function (): void {
    AiTaskModel::factory()->task(AiTask::FileInspector)->selecting('openai', 'gpt-5-nano')->reasoning(AiReasoningLevel::Low)->create();

    $resolvedSelection = resolver()->resolve(AiTask::FileInspector);

    expect([$resolvedSelection->model, $resolvedSelection->reasoning])->toBe(['gpt-5-nano', AiReasoningLevel::Low]);
});

test('a decision event override inherits each null field from the decision row', function (): void {
    AiTaskModel::factory()->task(AiTask::Decision)->selecting('openai', 'gpt-5.6-luna')->reasoning(AiReasoningLevel::High)->create();
    AiTaskModel::factory()->event('sonarr:Download')->reasoning(AiReasoningLevel::None)->create();

    $resolvedSelection = resolver()->resolve(AiTask::Decision, 'sonarr:Download');
    $other = resolver()->resolve(AiTask::Decision, 'radarr:Grab');

    expect([$resolvedSelection->model, $resolvedSelection->reasoning])->toBe(['gpt-5.6-luna', AiReasoningLevel::None])
        ->and([$other->model, $other->reasoning])->toBe(['gpt-5.6-luna', AiReasoningLevel::High]);
});

test('the decision task follows the chat default when it has no model', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();
    resolve(ChatTurnContext::class)->apply('anthropic', 'claude-opus-5-5', null);

    expect(resolver()->resolve(AiTask::Decision)->model)->toBe('gpt-5.6-luna');
});

test('the decision config reasoning applies when no row sets one', function (): void {
    config()->set('mediamanager.decision_agent.reasoning_level', 'low');

    expect(resolver()->resolve(AiTask::Decision)->reasoning)->toBe(AiReasoningLevel::Low);
});

test('title falls back to its config model, not the chat model', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();

    expect(resolver()->resolve(AiTask::Title)->model)->toBe('gpt-config-title');
});

test('the price refresh follows the chat default when unset', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();

    expect(resolver()->resolve(AiTask::PriceUpdater)->model)->toBe('gpt-5.6-luna');
});

test('the price refresh falls back to its config model before the chat model', function (): void {
    config()->set('mediamanager.ai.pricing.updater_model', 'gpt-config-updater');
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();

    expect(resolver()->resolve(AiTask::PriceUpdater)->model)->toBe('gpt-config-updater');
});

test('a price refresh row wins over its config model and clears back to it', function (): void {
    config()->set('mediamanager.ai.pricing.updater_model', 'gpt-config-updater');
    $priceUpdater = AiTaskModel::factory()->task(AiTask::PriceUpdater)->selecting('openai', 'gpt-saved-updater')->create();

    expect(resolver()->resolve(AiTask::PriceUpdater)->model)->toBe('gpt-saved-updater');

    $priceUpdater->delete();

    expect(resolver()->resolve(AiTask::PriceUpdater)->model)->toBe('gpt-config-updater');
});

test('a row with a model and no provider runs on the default provider, not the chat provider', function (AiTask $aiTask): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openrouter', 'x-ai/grok-4')->create();
    AiTaskModel::factory()->task($aiTask)->state(['model' => 'gpt-5-nano'])->create();

    $modelSelection = resolver()->resolve($aiTask)->modelSelection();

    expect([$modelSelection->provider, $modelSelection->model])->toBe(['openai', 'gpt-5-nano']);
})->with([AiTask::Title, AiTask::Decision, AiTask::FileInspector, AiTask::StuckDownloadInvestigator, AiTask::PriceUpdater]);

test('a chat row with a model and no provider runs on the default provider', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->state(['model' => 'gpt-5-mini'])->create();

    $modelSelection = resolver()->resolve(AiTask::Chat)->modelSelection();

    expect($modelSelection->toArray())->toBe(['provider' => 'openai', 'model' => 'gpt-5-mini']);
});

test('tasks that follow the chat model inherit the whole chat pair when unset', function (AiTask $aiTask): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openrouter', 'x-ai/grok-4')->create();

    $modelSelection = resolver()->resolve($aiTask)->modelSelection();

    expect([$modelSelection->provider, $modelSelection->model])->toBe(['openrouter', 'x-ai/grok-4']);
})->with([AiTask::Decision, AiTask::FileInspector, AiTask::StuckDownloadInvestigator, AiTask::PriceUpdater]);

test('a task row with its own provider and model runs on that pair', function (AiTask $aiTask, string $provider, string $model): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();
    AiTaskModel::factory()->task($aiTask)->selecting($provider, $model)->create();

    $modelSelection = resolver()->resolve($aiTask)->modelSelection();

    expect([$modelSelection->provider, $modelSelection->model])->toBe([$provider, $model]);
})->with([
    [AiTask::Decision, 'anthropic', 'claude-haiku-4-5'],
    [AiTask::FileInspector, 'openrouter', 'anthropic/claude-haiku-4.5'],
    [AiTask::StuckDownloadInvestigator, 'openrouter', 'anthropic/claude-haiku-4.5'],
    [AiTask::PriceUpdater, 'anthropic', 'claude-haiku-4-5'],
]);

test('the auto title model resolves to the title provider cheapest model', function (): void {
    config()->set('ai.providers.openrouter.key', 'sk-or-test');
    // laravel/ai's default cheapest model moves between releases; pin it.
    config()->set('ai.providers.openrouter.models.text.cheapest', 'anthropic/claude-haiku-4.5');
    AiTaskModel::factory()->task(AiTask::Title)->selecting('openrouter', 'auto')->create();

    $modelSelection = resolver()->resolve(AiTask::Title)->modelSelection();

    expect([$modelSelection->provider, $modelSelection->model])->toBe(['openrouter', 'anthropic/claude-haiku-4.5']);
});

test('the auto title model on an unconfigured provider falls back to the config title model', function (?string $configTitleModel, string $expected): void {
    config()->set('mediamanager.ai.title_model', $configTitleModel);
    AiTaskModel::factory()->task(AiTask::Title)->selecting('no-such-provider', 'auto')->create();

    $modelSelection = resolver()->resolve(AiTask::Title)->modelSelection();

    expect([$modelSelection->provider, $modelSelection->model])->toBe(['no-such-provider', $expected]);
})->with([
    'config title model' => ['gpt-config-title', 'gpt-config-title'],
    'config auto' => ['auto', 'gpt-5.4-nano'],
    'config blank' => [null, 'gpt-5.4-nano'],
]);

test('failover is off without a provider and carries an optional model', function (): void {
    expect(resolver()->failover())->toBeNull();

    AiTaskModel::factory()->task(AiTask::Failover)->state(['provider' => 'openrouter'])->create();

    expect(resolver()->failover())->toBe(['provider' => 'openrouter', 'model' => null]);
});

test('a failover row carries its model, and a blank model means the provider default', function (): void {
    $failover = AiTaskModel::factory()->task(AiTask::Failover)->selecting('anthropic', 'claude-haiku-4-5')->create();

    expect(resolver()->failover())->toBe(['provider' => 'anthropic', 'model' => 'claude-haiku-4-5']);

    $failover->update(['model' => '']);

    expect(resolver()->failover())->toBe(['provider' => 'anthropic', 'model' => null]);
});

test('saving a row flushes the memoised rows', function (): void {
    $resolver = resolver();
    expect($resolver->resolve(AiTask::Chat)->model)->toBe('gpt-config-chat');

    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();

    expect($resolver->resolve(AiTask::Chat)->model)->toBe('gpt-5.6-luna');
});

test('configured selections list every tier that names a model, one-based, leaving inherit tiers out', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-a')->conditions(20)->position(0)->create();
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('anthropic', 'claude-b')->position(1)->create();
    AiTaskModel::factory()->task(AiTask::Title)->position(0)->create();

    expect(resolver()->configuredSelections(AiTask::Chat))->toBe([
        ['position' => 1, 'provider' => 'openai', 'model' => 'gpt-a'],
        ['position' => 2, 'provider' => 'anthropic', 'model' => 'claude-b'],
    ])->and(resolver()->configuredSelections(AiTask::Title))->toBe([]);
});

test('configured selections resolve a tier like a run would', function (): void {
    config()->set('ai.providers.openrouter.key', 'sk-or-test');
    // laravel/ai's default cheapest model moves between releases; pin it.
    config()->set('ai.providers.openrouter.models.text.cheapest', 'anthropic/claude-haiku-4.5');
    AiTaskModel::factory()->task(AiTask::Title)->selecting('openrouter', 'auto')->position(0)->create();
    AiTaskModel::factory()->task(AiTask::Title)->state(['model' => 'gpt-no-provider'])->position(1)->create();

    expect(resolver()->configuredSelections(AiTask::Title))->toBe([
        ['position' => 1, 'provider' => 'openrouter', 'model' => 'anthropic/claude-haiku-4.5'],
        ['position' => 2, 'provider' => 'openai', 'model' => 'gpt-no-provider'],
    ]);
});

test('scopes lists the default scope and every event scope the task has rows in', function (): void {
    AiTaskModel::factory()->event('radarr:Grab')->selecting('openai', 'gpt-a')->create();
    AiTaskModel::factory()->event('radarr:Grab')->selecting('openai', 'gpt-b')->position(1)->create();
    AiTaskModel::factory()->event('sonarr:Download')->selecting('openai', 'gpt-c')->create();

    expect(resolver()->scopes(AiTask::Decision)->all())->toBe(['radarr:Grab', 'sonarr:Download', 'default'])
        ->and(resolver()->scopes(AiTask::Chat)->all())->toBe(['default']);
});

test('updating a row flushes the memoised walk', function (): void {
    $aiTaskModel = AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();
    $resolver = resolver();
    expect($resolver->resolve(AiTask::Chat)->model)->toBe('gpt-5.6-luna');

    $aiTaskModel->update(['model' => 'gpt-5-nano']);

    expect($resolver->resolve(AiTask::Chat)->model)->toBe('gpt-5-nano');
});

test('deleting a row flushes the memoised walk', function (): void {
    $aiTaskModel = AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->create();
    $resolver = resolver();
    expect($resolver->resolve(AiTask::Chat)->model)->toBe('gpt-5.6-luna');

    $aiTaskModel->delete();

    expect($resolver->resolve(AiTask::Chat)->model)->toBe('gpt-config-chat');
});

test('the decision default and an event scope resolve independently once both are memoised', function (): void {
    AiTaskModel::factory()->task(AiTask::Decision)->selecting('openai', 'gpt-5-nano')->create();
    AiTaskModel::factory()->event('sonarr:Download')->selecting('anthropic', 'claude-haiku-4-5')->create();
    $resolver = resolver();

    $resolvedSelection = $resolver->resolve(AiTask::Decision);
    $event = $resolver->resolve(AiTask::Decision, 'sonarr:Download');

    expect([$resolvedSelection->provider, $resolvedSelection->model])->toBe(['openai', 'gpt-5-nano'])
        ->and([$event->provider, $event->model])->toBe(['anthropic', 'claude-haiku-4-5'])
        ->and($resolver->resolve(AiTask::Decision)->model)->toBe('gpt-5-nano')
        ->and($resolver->resolve(AiTask::Decision, 'sonarr:Download')->model)->toBe('claude-haiku-4-5');
});

test('a chat turn reasoning set after a resolve applies on the next resolve of the memoised walk', function (): void {
    AiTaskModel::factory()->task(AiTask::Chat)->selecting('openai', 'gpt-5.6-luna')->reasoning(AiReasoningLevel::High)->create();
    $resolver = resolver();

    expect($resolver->resolve(AiTask::Chat)->reasoning)->toBe(AiReasoningLevel::High);

    resolve(ChatTurnContext::class)->apply(null, null, AiReasoningLevel::Low);
    $resolvedSelection = $resolver->resolve(AiTask::Chat);

    expect([$resolvedSelection->model, $resolvedSelection->reasoning])->toBe(['gpt-5.6-luna', AiReasoningLevel::Low]);
});

test('a verifier event override resolves on its own scope and inherits the verifier row', function (): void {
    AiTaskModel::factory()->task(AiTask::DecisionVerifier)->selecting('openai', 'gpt-verifier')->reasoning(AiReasoningLevel::High)->create();
    AiTaskModel::factory()->event('sonarr:Download', AiTask::DecisionVerifier)->reasoning(AiReasoningLevel::None)->create();
    AiTaskModel::factory()->event('radarr:Grab', AiTask::DecisionVerifier)->selecting('openai', 'gpt-grab-verifier')->create();
    AiTaskModel::factory()->event('radarr:Grab')->selecting('openai', 'gpt-grab-decision')->create();

    $resolvedSelection = resolver()->resolve(AiTask::DecisionVerifier, 'sonarr:Download');
    $grab = resolver()->resolve(AiTask::DecisionVerifier, 'radarr:Grab');
    $other = resolver()->resolve(AiTask::DecisionVerifier, 'sonarr:Grab');

    expect([$resolvedSelection->model, $resolvedSelection->reasoning])->toBe(['gpt-verifier', AiReasoningLevel::None])
        ->and($grab->model)->toBe('gpt-grab-verifier')
        ->and([$other->model, $other->reasoning])->toBe(['gpt-verifier', AiReasoningLevel::High])
        ->and(resolver()->resolve(AiTask::Decision, 'radarr:Grab')->model)->toBe('gpt-grab-decision');
});

test('a task without event scopes ignores the event key', function (): void {
    AiTaskModel::factory()->task(AiTask::FileInspector)->selecting('openai', 'gpt-inspector')->create();
    AiTaskModel::factory()->event('sonarr:Download', AiTask::FileInspector)->selecting('openai', 'gpt-stray')->create();

    expect(resolver()->resolve(AiTask::FileInspector, 'sonarr:Download')->model)->toBe('gpt-inspector');
});
