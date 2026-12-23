<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ApiKeysApiKeys;
use \SDKRuntime\Models\DTO;

final class ApiKeys extends DTO
{
    public ApiKeysApiKeys $apiKeys;
}
