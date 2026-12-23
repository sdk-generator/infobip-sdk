<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteResponseCriteria,
    N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteResponseDestinations
};
use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RouteStatus;
use \SDKRuntime\Attributes\{Format, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteResponse extends DTO
{
    public N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteResponseCriteria $criteria;

    #[Required, Items(min: 1, max: 10)]
    public N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteResponseDestinations $destinations;

    #[Required]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    #[Format('int32')]
    public int $order;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RouteStatus $status;

    public bool $transferOnly;
}
