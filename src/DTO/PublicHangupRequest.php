<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PublicErrorCode;
use \SDKRuntime\Models\DTO;

final class PublicHangupRequest extends DTO
{
    public PublicErrorCode $errorCode;
}
