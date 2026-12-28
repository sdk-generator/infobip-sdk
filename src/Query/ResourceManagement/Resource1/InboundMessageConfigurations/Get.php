<?php
declare(strict_types=1);

namespace InfobipSDK\Query\ResourceManagement\Resource1\InboundMessageConfigurations;

use \InfobipSDK\Enums\ConfigurationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public ConfigurationType $channel;

    public string $configurationKey;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    #[Length(min: 0, max: 50)]
    public string $keyword;

    public string $number;

    public string $numberKey;

    public string $resource;

    public string $resourceKey;
}
