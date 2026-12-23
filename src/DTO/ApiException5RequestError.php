<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiException5RequestError extends DTO
{
    public ApiRequestError4ServiceException $serviceException;
}
