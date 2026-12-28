<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post;

use \InfobipSDK\Enums\IysRecipientType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class TurkeyIysOptions extends DTO
{
    #[Format('int32')]
    public int $brandCode;

    #[Required]
    public IysRecipientType $recipientType;
}
