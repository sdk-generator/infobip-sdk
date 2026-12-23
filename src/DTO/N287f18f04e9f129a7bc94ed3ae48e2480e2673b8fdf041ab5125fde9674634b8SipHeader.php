<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SipHeader extends DTO
{
    #[Required, Pattern('^X-.*$'), Length(min: 1)]
    public string $headerName;

    public string $headerValue;
}
