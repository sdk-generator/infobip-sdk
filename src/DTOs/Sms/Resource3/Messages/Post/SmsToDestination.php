<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource3\Messages\Post;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class SmsToDestination extends DTO
{
    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Format('int32')]
    public int $networkId;

    #[Required, Length(min: 0, max: 64)]
    public string $to;
}
