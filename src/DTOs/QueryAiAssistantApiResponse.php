<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QueryAiAssistantApiResponse extends DTO
{
    public QueryAiAssistantApiResponseContext $context;

    #[Required]
    public string $response;
}
