<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CallIdConferenceIdPath extends UriParams
{
    #[Required]
    public string $callId;

    #[Required]
    public string $conferenceId;
}
