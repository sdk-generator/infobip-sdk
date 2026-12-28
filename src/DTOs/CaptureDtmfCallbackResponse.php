<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CaptureDtmfCallbackResponse extends DTO
{
    #[Required]
    public string $command;

    public bool $addCountryCode;

    #[Format('int32')]
    public int $digitTimeout;

    public string $fileId;

    public string $fileUrl;

    #[Required, Format('int32')]
    public int $maxLength;

    public string $terminator;

    #[Required, Format('int32')]
    public int $timeout;
}
