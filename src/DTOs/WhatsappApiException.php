<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class WhatsappApiException extends DTO
{
    public ApiRequestError $requestError;
}
