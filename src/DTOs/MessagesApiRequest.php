<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiRequest extends DTO
{
    #[Required, Items(min: 1)]
    public MessagesApiRequestMessages $messages;

    public MessagesApiRequestOptions $options;
}
