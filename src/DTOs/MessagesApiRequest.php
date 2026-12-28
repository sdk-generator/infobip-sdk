<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiRequest\Messages;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public Messages $messages;

    public MessagesApiRequestOptions $options;
}
