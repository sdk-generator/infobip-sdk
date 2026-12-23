<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationsResponseConfigurations;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationsResponse extends DTO
{
    #[Required]
    public C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationsResponseConfigurations $configurations;
}
