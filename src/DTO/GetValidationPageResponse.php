<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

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
