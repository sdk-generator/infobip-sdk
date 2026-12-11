<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Calls\Resource1\Conferences\ByConferenceId\Call;

final class ByCallId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'callId',
        'conferenceId',
    ];

    public string $callId;
    public string $conferenceId;

    public function __construct(string $callId, string $conferenceId)
    {
        $this->callId = $callId;
        $this->conferenceId = $conferenceId;
        $this->validateLevel('request');
    }
}
