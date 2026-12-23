<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RoutingRulesResultPageRoutes;
use \SDKRuntime\Models\DTO;

final class RoutingRulesResultPage extends DTO
{
    public Pagination $pagination;

    public RoutingRulesResultPageRoutes $routes;
}
