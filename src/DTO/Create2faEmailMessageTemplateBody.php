<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Create2faEmailMessageTemplateBody extends DTO
{
    #[Required]
    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

    #[Format('int32')]
    public int $pinLength;

    public PinType $pinType;
}
