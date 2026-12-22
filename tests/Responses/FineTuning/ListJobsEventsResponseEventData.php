<?php

use OpenAI\Responses\FineTuning\ListJobEventsResponseEventData;

test('from', function (): void {
    $result = ListJobEventsResponseEventData::from(fineTuningJobMetricsEventResource()['data']);

    expect($result)
        ->toBeInstanceOf(ListJobEventsResponseEventData::class)
        ->step->toBe(99)
        ->trainLoss->toBe(0.11462418735027)
        ->trainMeanTokenAccuracy->toBe(0.94999998807907);
});

test('from metrics without a training loss', function (): void {
    $data = fineTuningJobReinforcementMetricsEventResource()['data'];
    $result = ListJobEventsResponseEventData::from($data);

    expect($result)
        ->step->toBe(4)
        ->trainLoss->toBeNull()
        ->trainMeanTokenAccuracy->toBeNull()
        ->toArray()->toBe($data);

    expect($result['critic_rewards_mean'])->toBe(0.4375);
});

test('from data without metrics', function (): void {
    $data = ['blocked' => true, 'results' => [['category' => 'violence', 'flagged' => true]]];
    $result = ListJobEventsResponseEventData::from($data);

    expect($result)
        ->step->toBeNull()
        ->trainLoss->toBeNull()
        ->trainMeanTokenAccuracy->toBeNull()
        ->toArray()->toBe($data);
});

test('to array', function (): void {
    $result = ListJobEventsResponseEventData::from(fineTuningJobMetricsEventResource()['data']);

    expect($result->toArray())
        ->toBe(fineTuningJobMetricsEventResource()['data']);
});
