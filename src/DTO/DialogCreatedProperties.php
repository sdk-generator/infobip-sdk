<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DialogCreatedProperties extends DTO
{
    public string $apiBaseUrl;

    public Dialog $dialog;
}
