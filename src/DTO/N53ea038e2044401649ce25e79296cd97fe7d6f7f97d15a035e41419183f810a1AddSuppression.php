<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1ApiAddSuppressionType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1AddSuppression extends DTO
{
    #[Required]
    public string $domainName;

    #[Required, Items(min: 1, max: 1000)]
    public Strings $emailAddress;

    #[Required]
    public N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1ApiAddSuppressionType $type;
}
