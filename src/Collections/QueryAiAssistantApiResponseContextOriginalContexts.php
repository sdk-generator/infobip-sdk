<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\QueryAiAssistantApiResponseContextChunk;
use \TypedArray\TypedCollection;

final class QueryAiAssistantApiResponseContextOriginalContexts extends TypedCollection
{
    protected QueryAiAssistantApiResponseContextChunk $type;
}
