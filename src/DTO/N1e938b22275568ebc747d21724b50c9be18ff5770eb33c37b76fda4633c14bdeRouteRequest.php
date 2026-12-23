<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteRequestCriteria,
    N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteRequestDestinations
};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteRequest extends DTO
{
    public N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteRequestCriteria $criteria;

    #[Required, Items(min: 1, max: 10)]
    public N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteRequestDestinations $destinations;

    #[Required, Length(min: 1)]
    public string $name;

    public bool $transferOnly;
}
