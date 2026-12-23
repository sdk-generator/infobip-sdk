<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordRecordingStatusCallbackEvents;
use \SDKRuntime\Attributes\{Format, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"recordingStatusCallbackEvents":{"uniqueItems":true}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Record extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'record';

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallbackUrl $callback;

    public string $escapeDtmf;

    #[Format('int32')]
    public int $maxSilence;

    public bool $playBeep;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordRecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallbackUrl $recordingStatusCallbackUrl;

    #[Format('int32')]
    public int $timeout;
}
