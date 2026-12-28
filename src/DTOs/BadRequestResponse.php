<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class BadRequestResponse extends DTO
{
    #[Required]
    public string $detail;

    #[Required]
    public string $instance;

    #[Required, Format('int32')]
    public int $status;

    #[Required]
    public string $title;

    #[Required]
    public string $type;
}
