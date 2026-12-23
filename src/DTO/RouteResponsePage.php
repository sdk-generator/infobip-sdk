<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RouteResponsePageResults;
use \SDKRuntime\Models\DTO;

final class RouteResponsePage extends DTO
{
    public PageInfo $paging;

    public RouteResponsePageResults $results;
}
