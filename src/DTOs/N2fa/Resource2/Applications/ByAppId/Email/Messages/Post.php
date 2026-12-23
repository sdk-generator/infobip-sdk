<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Email\Messages;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

    #[Format('int32')]
    public int $pinLength;

    public PinType $pinType;
}
