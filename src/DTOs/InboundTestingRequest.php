<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundTestingRequest extends DTO
{
    #[Required]
    public PublicInboundMessage $message;

    #[Required, Length(min: 1)]
    public string $userDestination;
}
