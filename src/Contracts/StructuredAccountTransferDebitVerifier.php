<?php

declare(strict_types=1);

namespace LBHurtado\EmiCore\Contracts;

use LBHurtado\EmiCore\Data\Providers\AccountTransferRequestData;
use LBHurtado\EmiCore\Enums\AccountTransferDebitVerification;

interface StructuredAccountTransferDebitVerifier extends AccountTransferDebitVerifier
{
    public function inspectAccountTransferDebit(AccountTransferRequestData $request, string $providerTransactionId): AccountTransferDebitVerification;
}
