<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallsMessageContentType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CallsDtmfMessageContent extends DTO
{
    public CallsMessageContentType $type;

    #[Format('int32')]
    public int $dtmfMaxCodeLength;

    public string $dtmfTerminator;

    public string $text;

    #[Format('int32')]
    public int $timeoutSeconds;
}
