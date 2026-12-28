<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ForEachModel\DoModel;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ForEachModel extends DTO
{
    public string $delimiter;

    #[Required]
    public DoModel $do;

    #[Wire('for-each'), Required]
    public string $forEach;

    #[Required]
    public string $in;
}
