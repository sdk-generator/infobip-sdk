<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TableRows;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Table extends DTO
{
    #[Required, Items(min: 2, max: 8)]
    public TableRows $rows;
}
