<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class ConferencePlayRequest extends DTO
{
    #[Discriminator('type', ['FILE' => FilePlayContent2::class, 'RECORDING' => RecordingPlayContent2::class, 'TEXT' => TextPlayContent::class, 'TTY' => TtyPlayContent::class, 'URL' => UrlPlayContent2::class]), Required]
    public TextPlayContent|FilePlayContent2|RecordingPlayContent2|TtyPlayContent|UrlPlayContent2 $content;

    #[Format('int32')]
    public int $loopCount;
}
