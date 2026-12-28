<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ct\Resource1\Log\End\ByMessageId\Post;

use \InfobipSDK\DTOs\Ct\Resource1\Log\End\ByMessageId\Post\ApiRequestError\ServiceException;
use \SDKRuntime\Models\DTO;

final class ApiRequestError extends DTO
{
    public ServiceException $serviceException;
}
