<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\GetAllIpPoolsPaginatedResponse200Results;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetAllIpPoolsPaginatedResponse200 extends DTO
{
    #[Required]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6PageInfo $paging;

    #[Required]
    public GetAllIpPoolsPaginatedResponse200Results $results;
}
