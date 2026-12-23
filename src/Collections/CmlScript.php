<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    CaptureDtmf, CaptureSpeech, Dial2, Fetch, Hangup, Pause2, Play2, Record2, Say2, SendDtmf, StartRecording,
    StopRecording
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class CmlScript extends TypedCollection
{
    #[Discriminator('action')]
    protected CaptureDtmf|CaptureSpeech|Dial2|Fetch|Hangup|Pause2|Play2|Record2|Say2|SendDtmf|StartRecording|StopRecording $type;
}
