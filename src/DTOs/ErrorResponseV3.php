<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ErrorDetailArray;
use \InfobipSDK\Enums\ErrorCodeV3;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ErrorResponseV3 extends DTO
{
    #[Required, Format('int32')]
    public ErrorCodeV3 $code;

    public ErrorDetailArray $details;

    #[Format('int32')]
    public int $index;

    #[Required]
    public string $message;
}
