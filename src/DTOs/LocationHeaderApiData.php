<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DocumentHeaderApiDataFormat;
use \SDKRuntime\Models\DTO;

final class LocationHeaderApiData extends DTO
{
    public DocumentHeaderApiDataFormat $format;
}
