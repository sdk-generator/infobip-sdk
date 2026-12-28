<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\DialCallback\Post;

use \InfobipSDK\Collections\CallEndpointArray;
use \InfobipSDK\DTOs\{CallbackUrl, DialRecording};
use \InfobipSDK\DTOs\Markuplanguage\Resource1\Create\Post\MachineDetection;
use \SDKRuntime\Attributes\{Format, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Dial extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'dial';

    public bool $answerBeforeConnecting;

    public CallbackUrl $callback;

    #[Format('int32'), Range(min: 1, max: 30)]
    public int $connectTimeout;

    public CallbackUrl $endpointCallback;

    #[Required, Length(min: 1, max: 10)]
    public CallEndpointArray $endpoints;

    public string $from;

    #[Length(min: 0, max: 1)]
    public string $hangupOn;

    public MachineDetection $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public DialRecording $recording;

    public string $ringTone;

    public string $sendDtmf;
}
