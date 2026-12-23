<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Format2;
use \SDKRuntime\Models\DTO;

final class V1LocationHeaderApiData extends DTO
{
    public Format2 $format;
}
