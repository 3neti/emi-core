<?php

declare(strict_types=1);

namespace LBHurtado\EmiCore\Contracts;

use LBHurtado\EmiCore\Data\Providers\AccountTransferRequestData;
use LBHurtado\EmiCore\Enums\AccountTransferDebitVerification;

/** Read-only verification of the exact settled debit and a confirmed zero provider fee. */
interface ZeroFeeAccountTransferDebitVerifier extends StructuredAccountTransferDebitVerifier
{
    /**
     * Verified requires an exact match to the frozen request and explicit zero-fee evidence.
     * The result does not attest to the destination ledger credit.
     */
    public function inspectZeroFeeAccountTransferDebit(AccountTransferRequestData $request, string $providerTransactionId): AccountTransferDebitVerification;
}
