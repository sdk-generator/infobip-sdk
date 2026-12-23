<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class PublicPlayRequest extends DTO
{
    #[Discriminator('type', ['FILE' => FilePlayContent2::class, 'RECORDING' => RecordingPlayContent2::class, 'TEXT' => TextPlayContent::class, 'TTY' => TtyPlayContent::class, 'URL' => UrlPlayContent2::class]), Required]
    public TextPlayContent|FilePlayContent2|RecordingPlayContent2|TtyPlayContent|UrlPlayContent2 $content;

    public StringMap $customData;

    #[Format('int32')]
    public int $loopCount;

    public int $offset;

    #[Discriminator('type', ['DTMF' => DtmfTermination::class])]
    public DtmfTermination $stopOn;

    public int $timeout;
}
