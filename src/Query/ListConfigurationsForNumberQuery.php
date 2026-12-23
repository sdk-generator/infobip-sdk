<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class ListConfigurationsForNumberQuery extends QueryParams
{
    #[Format('int32')]
    public int $limit;

    #[Format('int32')]
    public int $page;
}
