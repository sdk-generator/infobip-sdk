<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Email\Messages\ByMsgId;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

    #[RequestOnly, Format('int32')]
    public int $pinLength;

    #[RequestOnly]
    public PinType $pinType;
}
