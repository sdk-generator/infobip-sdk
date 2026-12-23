<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RouteResponsePageResults;
use \SDKRuntime\Models\DTO;

final class RouteResponsePage extends DTO
{
    public PageInfo $paging;

    public RouteResponsePageResults $results;
}
