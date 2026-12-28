<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RouteResponseArray;
use \SDKRuntime\Models\DTO;

final class RouteResponsePage extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public RouteResponseArray $results;
}
