<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RequestDetailsResponseArray;
use \InfobipSDK\Enums\StatusResponse;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RequestStatusResponse extends DTO
{
    public RequestDetailsResponseArray $details;

    #[Required]
    public string $requestId;

    #[Required]
    public StatusResponse $status;
}
