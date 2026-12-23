<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ErrorResponseV3Details;
use \InfobipSDK\Enums\ErrorCodeV3;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ErrorResponseV3 extends DTO
{
    #[Required, Format('int32')]
    public ErrorCodeV3 $code;

    public ErrorResponseV3Details $details;

    #[Format('int32')]
    public int $index;

    #[Required]
    public string $message;
}
