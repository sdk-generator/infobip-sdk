<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InteractionMemoryPageApiResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractionMemoryPageApiResponse extends DTO
{
    #[Required]
    public PageInfo3 $paging;

    #[Required]
    public InteractionMemoryPageApiResponseResults $results;
}
