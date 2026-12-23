<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14TurkeyIysOptions extends DTO
{
    #[Format('int32')]
    public int $brandCode;

    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType $recipientType;
}
