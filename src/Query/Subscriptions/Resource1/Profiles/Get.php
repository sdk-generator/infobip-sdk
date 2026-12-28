<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Subscriptions\Resource1\Profiles;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $page;

    public string $size;
}
