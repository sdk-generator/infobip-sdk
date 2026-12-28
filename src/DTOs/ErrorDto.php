<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ErrorDto extends DTO
{
    public string $description;

    #[Format('int32')]
    public int $id;

    public string $name;
}
