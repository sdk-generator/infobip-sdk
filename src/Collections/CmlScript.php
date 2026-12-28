<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{CaptureDtmf, CaptureSpeech, Fetch, Hangup, SendDtmf, StartRecording, StopRecording};
use \InfobipSDK\DTOs\Webhooks\DialCallback\Post\{Dial, Pause, Play, Record, Say};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class CmlScript extends TypedCollection
{
    #[Discriminator('action')]
    protected CaptureDtmf|CaptureSpeech|Dial|Fetch|Hangup|Pause|Play|Record|Say|SendDtmf|StartRecording|StopRecording $type;
}
