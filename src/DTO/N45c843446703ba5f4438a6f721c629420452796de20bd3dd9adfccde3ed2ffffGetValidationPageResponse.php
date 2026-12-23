<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffGetValidationPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffGetValidationPageResponse extends DTO
{
    #[Required]
    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffCursorPageInfo $paging;

    #[Required]
    public N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffGetValidationPageResponseResults $results;
}
