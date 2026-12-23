<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class EmailMessage2 extends DTO
{
    public string $applicationId;

    public int $emailTemplateId;

    public string $from;

    public string $landingPageId;

    public string $messageId;

    #[Format('int32')]
    public int $pinLength;

    public PinType $pinType;
}
