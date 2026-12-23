<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetValidationPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetValidationPageResponse extends DTO
{
    #[Required]
    public CursorPageInfo2 $paging;

    #[Required]
    public GetValidationPageResponseResults $results;
}
