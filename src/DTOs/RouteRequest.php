<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RouteRequestCriteria, RouteRequestDestinations};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class RouteRequest extends DTO
{
    public RouteRequestCriteria $criteria;

    #[Required, Items(min: 1, max: 10)]
    public RouteRequestDestinations $destinations;

    #[Required, Length(min: 1)]
    public string $name;

    public bool $transferOnly;
}
