<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\DialCallback\Post;

use \InfobipSDK\Collections\Webhooks\DialCallback\Post\Record\RecordingStatusCallbackEvents;
use \InfobipSDK\DTOs\CallbackUrl;
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Record extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'record';

    #[Required]
    public CallbackUrl $callback;

    public string $escapeDtmf;

    #[Format('int32')]
    public int $maxSilence;

    public bool $playBeep;

    public RecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public CallbackUrl $recordingStatusCallbackUrl;

    #[Format('int32')]
    public int $timeout;
}
