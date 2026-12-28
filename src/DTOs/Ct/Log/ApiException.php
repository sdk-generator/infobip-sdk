<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ct\Log;

use \InfobipSDK\DTOs\Ct\Log\ApiException\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    public RequestError $requestError;
}
