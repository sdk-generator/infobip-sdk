<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\Email;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $applicationId;

    public string $from;

    #[RequestOnly]
    public StringMap $landingPagePlaceholders;

    #[Required]
    public string $messageId;

    public StringMap $placeholders;

    #[Required]
    public string $to;
}
