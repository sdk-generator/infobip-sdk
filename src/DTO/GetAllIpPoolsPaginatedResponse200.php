<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\GetAllIpPoolsPaginatedResponse200Results;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetAllIpPoolsPaginatedResponse200 extends DTO
{
    #[Required]
    public PageInfo4 $paging;

    #[Required]
    public GetAllIpPoolsPaginatedResponse200Results $results;
}
