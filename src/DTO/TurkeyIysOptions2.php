<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RecipientType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class TurkeyIysOptions2 extends DTO
{
    #[Format('int32')]
    public int $brandCode;

    #[Required]
    public RecipientType $recipientType;
}
