<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ErrorDetailsItemResponseArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ErrorDetailsResponse extends DTO
{
    #[Required, Format('int32')]
    public int $code;

    public ErrorDetailsItemResponseArray $details;

    #[Required, Format('int32')]
    public int $index;

    #[Required]
    public string $message;
}
