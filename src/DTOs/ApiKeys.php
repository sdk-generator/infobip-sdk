<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiKeyResponseArray;
use \SDKRuntime\Models\DTO;

final class ApiKeys extends DTO
{
    public ApiKeyResponseArray $apiKeys;
}
