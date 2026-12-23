<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0TurkeyIysOptions extends DTO
{
    #[Format('int32')]
    public int $brandCode;

    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType $recipientType;
}
