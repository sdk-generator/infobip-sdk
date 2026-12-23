<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DialEndpoints;
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Dial extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'dial';

    public bool $answerBeforeConnecting;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallbackUrl $callback;

    #[Format('int32'), Range(min: 1, max: 30)]
    public int $connectTimeout;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallbackUrl $endpointCallback;

    #[Required, Items(min: 1, max: 10)]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DialEndpoints $endpoints;

    public string $from;

    #[Length(min: 0, max: 1)]
    public string $hangupOn;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MachineDetection $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DialRecording $recording;

    public string $ringTone;

    public string $sendDtmf;
}
