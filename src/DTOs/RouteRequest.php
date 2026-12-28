<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Callrouting\Resource1\Routes\Get\SearchCriteriaArray;
use \InfobipSDK\Collections\RouteRequest\Destinations;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RouteRequest extends DTO
{
    public SearchCriteriaArray $criteria;

    #[Required, Length(min: 1, max: 10)]
    public Destinations $destinations;

    #[Required, Length(min: 1)]
    public string $name;

    public bool $transferOnly;
}
