<?php

use OpenAI\Responses\Conversations\ConversationItem;
use OpenAI\Responses\Conversations\ConversationItemList;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Responses\Responses\Output\OutputCompaction;
use OpenAI\Responses\Responses\Output\OutputProgram;
use OpenAI\Responses\Responses\Output\OutputProgramOutput;
use OpenAI\Responses\Responses\Output\OutputToolSearchCall;
use OpenAI\Responses\Responses\Output\OutputToolSearchOutput;

test('from', function (): void {
    $response = ConversationItemList::from(conversationItemListResource(), meta());

    expect($response)
        ->toBeInstanceOf(ConversationItemList::class)
        ->object->toBe('list')
        ->data->toBeArray()->toHaveCount(1)
        ->data->{0}->toBeInstanceOf(ConversationItem::class)
        ->firstId->toBe('msg_abc')
        ->lastId->toBe('msg_abc')
        ->hasMore->toBeFalse();

    expect($response->meta())
        ->toBeInstanceOf(MetaInformation::class);
});

test('as array accessible', function (): void {
    $response = ConversationItemList::from(conversationItemListResource(), meta());

    expect($response['object'])
        ->toBe('list');
});

test('to array', function (): void {
    $response = ConversationItemList::from(conversationItemListResource(), meta());

    expect($response->toArray())
        ->toBe(conversationItemListResource());
});

test('from program items', function (): void {
    $attributes = conversationItemListResource();
    $attributes['data'] = [outputProgram(), outputProgramOutput()];

    $response = ConversationItemList::from($attributes, meta());

    expect($response->data)
        ->toHaveCount(2);
    expect($response->data[0]->item)->toBeInstanceOf(OutputProgram::class);
    expect($response->data[1]->item)->toBeInstanceOf(OutputProgramOutput::class);
    expect($response->toArray())->toBe($attributes);
});

test('from compaction and tool search items', function (): void {
    $attributes = conversationItemListResource();
    $attributes['data'] = [outputToolSearchCall(), outputToolSearchOutput(), outputCompaction()];

    $response = ConversationItemList::from($attributes, meta());

    expect($response->data[0]->item)->toBeInstanceOf(OutputToolSearchCall::class);
    expect($response->data[1]->item)->toBeInstanceOf(OutputToolSearchOutput::class);
    expect($response->data[2]->item)->toBeInstanceOf(OutputCompaction::class);
    expect($response->toArray())->toEqual($attributes);
});
