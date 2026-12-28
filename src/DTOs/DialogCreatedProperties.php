<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DialogCreatedProperties extends DTO
{
    public string $apiBaseUrl;

    public Dialog $dialog;
}
