<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CaptureDtmfCallbackResponse extends DTO
{
    #[Required]
    public string $command;

    public bool $addCountryCode;

    #[Format('int32')]
    public int $digitTimeout;

    public string $fileId;

    public string $fileUrl;

    #[Format('int32')]
    public int $maxLength;

    public string $terminator;

    #[Format('int32')]
    public int $timeout;
}
