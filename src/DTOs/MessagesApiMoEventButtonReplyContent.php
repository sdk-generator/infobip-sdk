<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventButtonReplyContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public string $id;

    public string $payload;

    #[Required]
    public string $text;
}
