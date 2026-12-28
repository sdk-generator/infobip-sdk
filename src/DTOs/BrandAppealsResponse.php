<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandAppealPreviewArray;
use \SDKRuntime\Models\DTO;

final class BrandAppealsResponse extends DTO
{
    public BrandAppealPreviewArray $appeals;
}
