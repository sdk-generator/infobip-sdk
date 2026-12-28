<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\ByPinId\Resend\Email;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[RequestOnly]
    public StringMap $landingPagePlaceholders;

    #[RequestOnly]
    public StringMap $placeholders;
}
