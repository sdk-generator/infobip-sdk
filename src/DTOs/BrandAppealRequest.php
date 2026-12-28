<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppealDocumentArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BrandAppealRequest extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public AppealDocumentArray $documents;

    #[Length(min: 0, max: 1024)]
    public string $explanation;
}
