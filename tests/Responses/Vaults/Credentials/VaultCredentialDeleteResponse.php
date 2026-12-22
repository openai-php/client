<?php

use OpenAI\Responses\Vaults\Credentials\VaultCredentialDeleteResponse;

test('from', function (): void {
    $result = VaultCredentialDeleteResponse::from(vaultCredentialDeleteResource(), meta());

    expect($result)
        ->id->toBe('credential_abc123')
        ->object->toBe('vault.credential.deleted')
        ->deleted->toBeTrue();
});

test('as array accessible', function (): void {
    $result = VaultCredentialDeleteResponse::from(vaultCredentialDeleteResource(), meta());

    expect($result['deleted'])
        ->toBeTrue();
});

test('to array', function (): void {
    $result = VaultCredentialDeleteResponse::from(vaultCredentialDeleteResource(), meta());

    expect($result->toArray())
        ->toBe(vaultCredentialDeleteResource());
});

test('fake', function (): void {
    $response = VaultCredentialDeleteResponse::fake();

    expect($response)
        ->toBeInstanceOf(VaultCredentialDeleteResponse::class)
        ->deleted->toBeTrue();
});
