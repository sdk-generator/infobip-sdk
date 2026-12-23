<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980CallingPermissionActionLimit extends DTO
{
    #[Required, Format('int32')]
    public int $currentUsage;

    public string $limitExpirationTime;

    #[Required, Format('int32')]
    public int $maxAllowed;

    #[Required]
    public string $timePeriod;
}
