<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Format;
use \SDKRuntime\Models\DTO;

final class LocationHeaderApiData extends DTO
{
    public Format $format;
}
