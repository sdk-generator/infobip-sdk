<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsCountryProvidersPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsCountryProvidersPageResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public RcsCountryProvidersPageResponseResults $results;
}
