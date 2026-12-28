<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QueryAiAssistantApiResponseContextChunk extends DTO
{
    #[Required]
    public string $filename;

    #[Required]
    public string $text;
}
