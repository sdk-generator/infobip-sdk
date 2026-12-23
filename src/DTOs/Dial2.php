<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Dial2Endpoints;
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Dial2 extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'dial';

    public bool $answerBeforeConnecting;

    public CallbackUrl $callback;

    #[Format('int32'), Range(min: 1, max: 30)]
    public int $connectTimeout;

    public CallbackUrl $endpointCallback;

    #[Required, Items(min: 1, max: 10)]
    public Dial2Endpoints $endpoints;

    public string $from;

    #[Length(min: 0, max: 1)]
    public string $hangupOn;

    public MachineDetection2 $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public DialRecording $recording;

    public string $ringTone;

    public string $sendDtmf;
}
