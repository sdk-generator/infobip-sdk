<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Catalogs\Resource1\Catalogs\Get;

use \InfobipSDK\DTOs\ApiRequestError;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    #[Required]
    public ApiRequestError $requestError;
}
