<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetPushApplicationQuery extends QueryParams
{
    public bool $useAppCodeAsAppId;
}
