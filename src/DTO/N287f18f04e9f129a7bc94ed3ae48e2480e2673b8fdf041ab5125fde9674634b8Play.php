<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"loopCount":{"exclusiveMinimum":0}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Play extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'play';

    #[Discriminator('type'), Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8FilePlayContent|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8UrlPlayContent|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingPlayContent $content;

    #[Format('int32'), Range(min: 0)]
    public int $loopCount;
}
