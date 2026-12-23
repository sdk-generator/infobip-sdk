<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfoPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfoPageResponse extends DTO
{
    #[Required]
    public N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1ApiPageDetails $paging;

    #[Required]
    public N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfoPageResponseResults $results;
}
