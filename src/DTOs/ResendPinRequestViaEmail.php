<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ResendPinRequestViaEmail extends DTO
{
    #[RequestOnly]
    public StringMap $landingPagePlaceholders;

    #[RequestOnly]
    public StringMap $placeholders;
}
