<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventListReplyContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    #[Required]
    public string $id;

    #[Required]
    public string $text;
}
