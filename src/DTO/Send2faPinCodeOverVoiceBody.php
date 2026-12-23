<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Send2faPinCodeOverVoiceBody extends DTO
{
    #[RequestOnly, Required]
    public string $applicationId;

    public string $from;

    #[RequestOnly, Required]
    public string $messageId;

    #[RequestOnly]
    public StringMap $placeholders;

    #[RequestOnly, Required]
    public string $to;

    #[RequestOnly]
    public bool $trackDelivery;
}
