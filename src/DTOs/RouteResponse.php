<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RouteResponseCriteria, RouteResponseDestinations};
use \InfobipSDK\Enums\RouteStatus;
use \SDKRuntime\Attributes\{Format, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class RouteResponse extends DTO
{
    public RouteResponseCriteria $criteria;

    #[Required, Items(min: 1, max: 10)]
    public RouteResponseDestinations $destinations;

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
