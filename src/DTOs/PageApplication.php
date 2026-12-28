<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApplicationArray;
use \SDKRuntime\Models\DTO;

final class PageApplication extends DTO
{
    public ProvisioningPageInfo $paging;

    public ApplicationArray $results;
}
