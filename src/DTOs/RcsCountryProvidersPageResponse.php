<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CountryProvidersArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsCountryProvidersPageResponse extends DTO
{
    #[Required]
    public PageArticleListItemResponsePageInfo $paging;

    #[Required]
    public CountryProvidersArray $results;
}
