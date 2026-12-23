<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ConferenceWithErrorCodeProperties extends DTO
{
    public Conference $conference;

    public ErrorCodeInfo $errorCode;
}
