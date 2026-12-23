<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NumberRecyclingCheckResponse200 extends DTO
{
    public bool $phoneNumberRecycled;
}
