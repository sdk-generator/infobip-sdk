<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetArticleQuery extends QueryParams
{
    public bool $recordView;
}
