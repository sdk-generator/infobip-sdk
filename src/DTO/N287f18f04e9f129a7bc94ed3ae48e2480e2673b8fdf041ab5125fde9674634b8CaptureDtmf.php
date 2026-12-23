<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"maxLength":{"exclusiveMinimum":0}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CaptureDtmf extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'captureDtmf';

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CaptureDtmfCallbackUrl $callback;

    #[Format('int32'), Range(min: 0, max: 30)]
    public int $maxLength;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CapturePlayInstruction $play;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CaptureSayInstruction $say;

    public string $terminator;

    #[Format('int32'), Range(min: 1, max: 30)]
    public int $timeout;
}
