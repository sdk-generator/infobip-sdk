<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"loopCount":{"exclusiveMinimum":0}}}')]
final class Play2 extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'play';

    #[Discriminator('type'), Required]
    public FilePlayContent|UrlPlayContent|RecordingPlayContent $content;

    #[Format('int32'), Range(min: 0)]
    public int $loopCount;
}
