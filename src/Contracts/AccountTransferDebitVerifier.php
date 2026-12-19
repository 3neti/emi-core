<?php

declare(strict_types=1);

namespace LBHurtado\EmiCore\Contracts;

use LBHurtado\EmiCore\Data\Providers\AccountTransferRequestData;

/** Optional read-only verification of the source debit for an existing account transfer. */
interface AccountTransferDebitVerifier extends AccountTransferProvider
{
    /**
     * Verify that the settled bank transaction and its source ledger debit match the frozen request.
     * A positive result does not verify destination credit or resolve an ambiguous provider fee.
     */
    public function verifySettledDebit(AccountTransferRequestData $request, string $providerTransactionId): bool;
}
