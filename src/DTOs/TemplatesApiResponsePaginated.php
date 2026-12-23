<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplatesApiResponsePaginatedResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplatesApiResponsePaginated extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public TemplatesApiResponsePaginatedResults $results;
}
