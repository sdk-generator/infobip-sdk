<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RuleApiResponseArray;
use \SDKRuntime\Models\DTO;

final class RoutingRulesResultPage extends DTO
{
    public Pagination $pagination;

    public RuleApiResponseArray $routes;
}
