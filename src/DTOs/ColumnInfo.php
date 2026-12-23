<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ColumnDataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ColumnInfo extends DTO
{
    #[Required]
    public ColumnDataType $columnDataType;

    #[Required]
    public string $columnName;
}
