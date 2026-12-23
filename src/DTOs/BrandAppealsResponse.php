<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandAppealsResponseAppeals;
use \SDKRuntime\Models\DTO;

final class BrandAppealsResponse extends DTO
{
    public BrandAppealsResponseAppeals $appeals;
}
