<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Record2RecordingStatusCallbackEvents;
use \SDKRuntime\Attributes\{Format, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"recordingStatusCallbackEvents":{"uniqueItems":true}}}')]
final class Record2 extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'record';

    #[Required]
    public CallbackUrl $callback;

    public string $escapeDtmf;

    #[Format('int32')]
    public int $maxSilence;

    public bool $playBeep;

    public Record2RecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public CallbackUrl $recordingStatusCallbackUrl;

    #[Format('int32')]
    public int $timeout;
}
