<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\StatusResponse;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RequestDetailsResponse extends DTO
{
    #[Required]
    public string $account;

    #[Format('int32')]
    public int $errorCode;

    public string $errorMessage;

    #[Required]
    public StatusResponse $status;
}
