<?php

use OpenAI\Responses\Skills\Versions\SkillVersionDeleteResponse;

test('from', function (): void {
    $result = SkillVersionDeleteResponse::from(skillVersionDeleteResource(), meta());

    expect($result)
        ->id->toBe('skillver_abc123')
        ->object->toBe('skill.version.deleted')
        ->deleted->toBeTrue()
        ->version->toBe('1');
});

test('as array accessible', function (): void {
    $result = SkillVersionDeleteResponse::from(skillVersionDeleteResource(), meta());

    expect($result['version'])
        ->toBe('1');
});

test('to array', function (): void {
    $result = SkillVersionDeleteResponse::from(skillVersionDeleteResource(), meta());

    expect($result->toArray())
        ->toBe(skillVersionDeleteResource());
});

test('fake', function (): void {
    $response = SkillVersionDeleteResponse::fake();

    expect($response)
        ->toBeInstanceOf(SkillVersionDeleteResponse::class);
});
