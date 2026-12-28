<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ct\Resource1\Log\End\ByMessageId\Post;

use \InfobipSDK\DTOs\Ct\Resource1\Log\End\ByMessageId\Post\ApiException\RequestError;
use \SDKRuntime\Models\DTO;

final class ApiException extends DTO
{
    public RequestError $requestError;
}
