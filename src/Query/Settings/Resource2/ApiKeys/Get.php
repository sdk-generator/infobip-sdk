<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Settings\Resource2\ApiKeys;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $accountId;

    public string $apiKeySecret;

    public bool $enabled;

    public string $name;

    public string $orderBy;

    public string $orderDirection;

    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $size;
}
