<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CredentialsResponse extends DTO
{
    public string $apiId;

    public string $key;
}
