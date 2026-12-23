<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DomainInfoPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DomainInfoPageResponse extends DTO
{
    #[Required]
    public ApiPageDetails $paging;

    #[Required]
    public DomainInfoPageResponseResults $results;
}
