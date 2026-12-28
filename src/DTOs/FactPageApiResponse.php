<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FactApiResponseArray;
use \InfobipSDK\DTOs\FactPageApiResponse\PageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FactPageApiResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public FactApiResponseArray $results;
}
