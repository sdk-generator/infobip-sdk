<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ConfigurationType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Request\QueryParams;

final class GetInboundConfigurationsQuery extends QueryParams
{
    #[Required]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ConfigurationType $channel;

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
