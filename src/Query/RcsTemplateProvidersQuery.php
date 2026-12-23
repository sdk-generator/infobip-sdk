<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class RcsTemplateProvidersQuery extends QueryParams
{
    public string $countryCode;

    public string $sender;
}
