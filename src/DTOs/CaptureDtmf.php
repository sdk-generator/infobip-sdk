<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"maxLength":{"exclusiveMinimum":0}}}')]
final class CaptureDtmf extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'captureDtmf';

    #[Required]
    public CaptureDtmfCallbackUrl $callback;

    #[Format('int32'), Range(min: 0, max: 30)]
    public int $maxLength;

    public CapturePlayInstruction $play;

    public CaptureSayInstruction $say;

    public string $terminator;

    #[Format('int32'), Range(min: 1, max: 30)]
    public int $timeout;
}
