<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Parameter extends DTO
{
    #[Required, Length(min: 1)]
    public string $name;

    public string $value;
}
