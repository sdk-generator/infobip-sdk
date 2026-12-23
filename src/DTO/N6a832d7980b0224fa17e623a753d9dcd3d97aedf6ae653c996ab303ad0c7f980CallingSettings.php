<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RouteStatus,
    N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980CallIconVisibility
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980CallingSettings extends DTO
{
    #[Required]
    public N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980CallIconVisibility $callIconVisibility;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RouteStatus $callbackPermissionStatus;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RouteStatus $status;
}
