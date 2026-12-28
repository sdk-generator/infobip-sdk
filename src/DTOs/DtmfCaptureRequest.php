<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\Calls\Resource1\Calls\ByCallId\Capture\Dtmf\Post\{
    FilePlayContent, RecordingPlayContent, UrlPlayContent
};
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class DtmfCaptureRequest extends DTO
{
    public StringMap $customData;

    #[Format('int32')]
    public int $digitTimeout;

    #[Required, Format('int32')]
    public int $maxLength;

    #[Discriminator('type', ['FILE' => FilePlayContent::class, 'RECORDING' => RecordingPlayContent::class, 'TEXT' => TextPlayContent::class, 'TTY' => TtyPlayContent::class, 'URL' => UrlPlayContent::class])]
    public TextPlayContent|FilePlayContent|RecordingPlayContent|TtyPlayContent|UrlPlayContent $playContent;

    public string $terminator;

    #[Required, Format('int32')]
    public int $timeout;
}
