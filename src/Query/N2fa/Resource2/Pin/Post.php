<?php
declare(strict_types=1);

namespace InfobipSDK\Query\N2fa\Resource2\Pin;

use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public bool $ncNeeded;
}
