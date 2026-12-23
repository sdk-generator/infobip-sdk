<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class SipHeader extends DTO
{
    #[Required, Pattern('^X-.*$'), Length(min: 1)]
    public string $headerName;

    public string $headerValue;
}
