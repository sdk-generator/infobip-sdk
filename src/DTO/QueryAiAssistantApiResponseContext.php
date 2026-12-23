<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    QueryAiAssistantApiResponseContextOriginalContexts, QueryAiAssistantApiResponseContextRerankedContexts
};
use \SDKRuntime\Models\DTO;

final class QueryAiAssistantApiResponseContext extends DTO
{
    public QueryAiAssistantApiResponseContextOriginalContexts $originalContexts;

    public QueryAiAssistantApiResponseContextRerankedContexts $rerankedContexts;
}
