<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Format2;
use \SDKRuntime\Models\DTO;

final class V1DocumentHeaderApiData extends DTO
{
    public Format2 $format;
}
