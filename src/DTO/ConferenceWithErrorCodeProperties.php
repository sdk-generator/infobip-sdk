<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ConferenceWithErrorCodeProperties extends DTO
{
    public Conference $conference;

    public ErrorCodeInfo $errorCode;
}
