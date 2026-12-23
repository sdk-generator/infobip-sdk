<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CreateEmailMessageRequest extends DTO
{
    #[Required]
    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

    #[Format('int32')]
    public int $pinLength;

    public PinType $pinType;
}
