<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DeleteSuppressionRequestSuppressions;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DeleteSuppressionRequest extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DeleteSuppressionRequestSuppressions $suppressions;
}
