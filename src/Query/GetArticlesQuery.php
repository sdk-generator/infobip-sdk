<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetArticlesQuery extends QueryParams
{
    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $searchExp;

    #[Format('int32'), Range(min: 1, max: 5000)]
    public int $size;

    public string $sort;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus $status;

    public string $tag;
}
