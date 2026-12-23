<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMoEventContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEventSubjectContent extends DTO
{
    #[Required]
    public MessagesApiMoEventContentType $type;

    public string $cleanText;

    public string $keyword;

    public string $text;
}
