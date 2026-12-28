<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Calls\ByCallId\Capture\Dtmf\Post\{
    FilePlayContent, RecordingPlayContent, UrlPlayContent
};
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class ConferencePlayRequest extends DTO
{
    #[Discriminator('type', ['FILE' => FilePlayContent::class, 'RECORDING' => RecordingPlayContent::class, 'TEXT' => TextPlayContent::class, 'TTY' => TtyPlayContent::class, 'URL' => UrlPlayContent::class]), Required]
    public TextPlayContent|FilePlayContent|RecordingPlayContent|TtyPlayContent|UrlPlayContent $content;

    #[Format('int32')]
    public int $loopCount;
}
