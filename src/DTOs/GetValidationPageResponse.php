<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\GetValidationArray;
use \InfobipSDK\DTOs\Email\Resource2\Validations\Get\CursorPageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetValidationPageResponse extends DTO
{
    #[Required]
    public CursorPageInfo $paging;

    #[Required]
    public GetValidationArray $results;
}
