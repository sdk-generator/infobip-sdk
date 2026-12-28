<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Rcs\Resource1\Templates\TemplateProviders;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $countryCode;

    public string $sender;
}
