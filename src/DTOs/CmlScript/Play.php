<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CmlScript;

use \InfobipSDK\DTOs\PlayContent\{FilePlayContent, RecordingPlayContent, UrlPlayContent};
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Play extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'play';

    #[Discriminator('type'), Required]
    public FilePlayContent|UrlPlayContent|RecordingPlayContent $content;

    #[Format('int32'), Range(min: 1)]
    public int $loopCount;
}
