<?php
declare(strict_types=1);

namespace InfobipSDK\Query\KnowledgeBase\Resource1\Articles\ByArticleId;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $recordView;
}
