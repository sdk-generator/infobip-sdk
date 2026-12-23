<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class DtmfCaptureRequest extends DTO
{
    public StringMap $customData;

    #[Format('int32')]
    public int $digitTimeout;

    #[Required, Format('int32')]
    public int $maxLength;

    #[Discriminator('type', ['FILE' => FilePlayContent2::class, 'RECORDING' => RecordingPlayContent2::class, 'TEXT' => TextPlayContent::class, 'TTY' => TtyPlayContent::class, 'URL' => UrlPlayContent2::class])]
    public TextPlayContent|FilePlayContent2|RecordingPlayContent2|TtyPlayContent|UrlPlayContent2 $playContent;

    public string $terminator;

    #[Required, Format('int32')]
    public int $timeout;
}
