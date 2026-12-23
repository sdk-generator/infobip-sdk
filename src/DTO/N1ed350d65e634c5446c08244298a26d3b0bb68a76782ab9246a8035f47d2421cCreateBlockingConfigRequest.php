<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateBlockingConfigRequestPlatforms;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateBlockingConfigRequest extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public N1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421cCreateBlockingConfigRequestPlatforms $platforms;
}
