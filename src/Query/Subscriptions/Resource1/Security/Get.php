<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Subscriptions\Resource1\Security;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $page;

    public string $size;
}
