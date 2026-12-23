<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigPageResponse extends DTO
{
    #[Required]
    public N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cPageInfo $paging;

    #[Required]
    public N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cBlockingConfigPageResponseResults $results;
}
