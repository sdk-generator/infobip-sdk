<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\IpManagement\Paginated\Ips\Get;

use \InfobipSDK\Collections\IpDetailResponseArray;
use \InfobipSDK\DTOs\ProvisioningPageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public ProvisioningPageInfo $paging;

    #[Required]
    public IpDetailResponseArray $results;
}
