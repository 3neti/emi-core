<?php

declare(strict_types=1);

use LBHurtado\EmiCore\Enums\AccountTransferDebitVerification;

it('retries only temporary debit verification outcomes', function (): void {
    $retryable = array_filter(
        AccountTransferDebitVerification::cases(),
        fn (AccountTransferDebitVerification $outcome): bool => $outcome->retryable(),
    );

    expect(array_values($retryable))->toBe([
        AccountTransferDebitVerification::SettlementPending,
        AccountTransferDebitVerification::DebitMissing,
        AccountTransferDebitVerification::ProviderUnavailable,
    ]);
});
