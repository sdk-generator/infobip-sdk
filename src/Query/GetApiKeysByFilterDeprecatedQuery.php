<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetApiKeysByFilterDeprecatedQuery extends QueryParams
{
    public bool $enabled;

    #[Format('int32')]
    public int $limit;

    public string $name;

    public string $publicApiKey;
}
