<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Calls\Resource1\Conferences\ByConferenceId\Call;

use \SDKRuntime\Request\UriParams;

final class ByCallId extends UriParams
{
    public string $callId;

    public string $conferenceId;
}
