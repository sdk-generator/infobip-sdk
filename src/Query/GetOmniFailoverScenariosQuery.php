<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetOmniFailoverScenariosQuery extends QueryParams
{
    public bool $isDefault;

    #[Format('int32'), Range(min: 0)]
    public int $limit;

    #[Format('int32'), Range(min: 0)]
    public int $page;
}
