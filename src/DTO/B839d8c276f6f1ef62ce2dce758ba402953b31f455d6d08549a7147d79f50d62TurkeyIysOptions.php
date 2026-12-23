<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62TurkeyIysOptions extends DTO
{
    #[Format('int32')]
    public int $brandCode;

    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType $recipientType;
}
