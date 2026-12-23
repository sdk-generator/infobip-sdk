<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8StartRecordingRecordingStatusCallbackEvents;
use \SDKRuntime\Attributes\{Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"recordingStatusCallbackEvents":{"uniqueItems":true}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8StartRecording extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'startRecording';

    public bool $playBeep;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8StartRecordingRecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallbackUrl $recordingStatusCallbackUrl;
}
