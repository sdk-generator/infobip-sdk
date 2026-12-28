<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TableRowItemArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Table extends DTO
{
    #[Required, Length(min: 2, max: 8)]
    public TableRowItemArray $rows;
}
