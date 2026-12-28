<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Callrouting\Resource1\Routes\Get\SearchCriteriaArray;
use \InfobipSDK\Collections\RouteResponse\Destinations;
use \InfobipSDK\Enums\RouteStatus;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class RouteResponse extends DTO
{
    public SearchCriteriaArray $criteria;

    #[Required, Length(min: 1, max: 10)]
    public Destinations $destinations;

    #[Required]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    #[Format('int32')]
    public int $order;

    #[Required]
    public RouteStatus $status;

    public bool $transferOnly;
}
