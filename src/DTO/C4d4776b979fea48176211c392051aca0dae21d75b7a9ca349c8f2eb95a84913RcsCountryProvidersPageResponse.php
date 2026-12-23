<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsCountryProvidersPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsCountryProvidersPageResponse extends DTO
{
    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913PageInfo $paging;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsCountryProvidersPageResponseResults $results;
}
