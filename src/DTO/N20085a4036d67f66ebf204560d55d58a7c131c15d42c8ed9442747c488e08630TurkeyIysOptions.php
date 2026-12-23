<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630TurkeyIysOptions extends DTO
{
    #[Format('int32')]
    public int $brandCode;

    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbRecipientType $recipientType;
}
