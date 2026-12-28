<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TableRowEffect;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TableRowItem extends DTO
{
    public TableRowEffect $rowType;

    #[Required, Length(min: 3, max: 36)]
    public string $title;

    #[Required, Length(min: 3, max: 90)]
    public string $value;
}
