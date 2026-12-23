<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CredentialsResponse extends DTO
{
    public string $apiId;

    public string $key;
}
