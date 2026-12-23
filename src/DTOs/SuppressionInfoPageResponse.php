<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SuppressionInfoPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SuppressionInfoPageResponse extends DTO
{
    #[Required]
    public ApiPageDetails $paging;

    #[Required]
    public SuppressionInfoPageResponseResults $results;
}
