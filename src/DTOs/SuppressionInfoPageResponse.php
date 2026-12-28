<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SuppressionInfoArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SuppressionInfoPageResponse extends DTO
{
    #[Required]
    public ApiPageDetails $paging;

    #[Required]
    public SuppressionInfoArray $results;
}
