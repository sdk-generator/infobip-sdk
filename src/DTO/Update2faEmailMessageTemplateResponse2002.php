<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PinType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Update2faEmailMessageTemplateResponse2002 extends DTO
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
