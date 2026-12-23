<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2MessageResponseMessageResponseDetails extends DTO
{
    public string $destination;

    public stdClass $details;

    public string $messageId;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2MessageStatus $status;
}
