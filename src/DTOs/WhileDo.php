<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhileDo\DoModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhileDo extends DTO
{
    #[Required]
    public DoModel $do;

    #[Required]
    public string $while;
}
