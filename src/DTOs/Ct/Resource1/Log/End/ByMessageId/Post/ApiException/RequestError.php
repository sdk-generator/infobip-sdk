<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ct\Resource1\Log\End\ByMessageId\Post\ApiException;

use \InfobipSDK\DTOs\Ct\Resource1\Log\End\ByMessageId\Post\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class RequestError extends DTO
{
    public ServiceException $serviceException;
}
