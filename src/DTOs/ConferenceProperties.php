<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ConferenceProperties extends DTO
{
    public string $apiBaseUrl;

    public Conference $conference;
}
