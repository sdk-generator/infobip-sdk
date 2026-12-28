<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\Calls\Resource1\Calls\ByCallId\Capture\Dtmf\Post\{
    FilePlayContent, RecordingPlayContent, UrlPlayContent
};
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class PublicPlayRequest extends DTO
{
    #[Discriminator('type', ['FILE' => FilePlayContent::class, 'RECORDING' => RecordingPlayContent::class, 'TEXT' => TextPlayContent::class, 'TTY' => TtyPlayContent::class, 'URL' => UrlPlayContent::class]), Required]
    public TextPlayContent|FilePlayContent|RecordingPlayContent|TtyPlayContent|UrlPlayContent $content;

    public StringMap $customData;

    #[Format('int32')]
    public int $loopCount;

    public int $offset;

    #[Discriminator('type', ['DTMF' => DtmfTermination::class])]
    public DtmfTermination $stopOn;

    public int $timeout;
}
