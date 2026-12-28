<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IbResourcesResponse\Results;
use \SDKRuntime\Models\DTO;

final class IbResourcesResponse extends DTO
{
    public ProvisioningPageInfo $paging;

    public Results $results;
}
