<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LocalizationType;
use \SDKRuntime\Models\DTO;

final class BrowserDetectedLocalization extends DTO
{
    public LocalizationType $type;
}
