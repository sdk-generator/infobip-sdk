<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Subscriptions\Resource1\Security\Get\SecurityResponseArray;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Certificates\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class SecurityPage extends DTO
{
    public PageInfo $paging;

    public SecurityResponseArray $results;
}
