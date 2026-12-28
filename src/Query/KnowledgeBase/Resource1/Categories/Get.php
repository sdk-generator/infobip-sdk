<?php
declare(strict_types=1);

namespace InfobipSDK\Query\KnowledgeBase\Resource1\Categories;

use \InfobipSDK\Enums\ContentScope;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $name;

    #[Format('int32'), Range(min: 0)]
    public int $page;

    public ContentScope $scope;

    #[Format('int32'), Range(min: 1, max: 5000)]
    public int $size;

    public string $sort;
}
