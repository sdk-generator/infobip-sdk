<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Push\Resource3\Messages\Post\MessageResponseMessageResponseDetailsArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PushUnificationResponse extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public MessageResponseMessageResponseDetailsArray $messages;
}
