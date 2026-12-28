<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QueryAiAssistantApiResponseContextChunkArray;
use \SDKRuntime\Models\DTO;

final class QueryAiAssistantApiResponseContext extends DTO
{
    public QueryAiAssistantApiResponseContextChunkArray $originalContexts;

    public QueryAiAssistantApiResponseContextChunkArray $rerankedContexts;
}
