<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Camara\KycMatch\V03\MatchModel\Post\RequestError;
use \SDKRuntime\Models\DTO;

final class PlatformErrorResponse extends DTO
{
    public RequestError $requestError;
}
