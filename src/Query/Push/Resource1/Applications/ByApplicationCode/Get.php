<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Push\Resource1\Applications\ByApplicationCode;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $useAppCodeAsAppId;
}
