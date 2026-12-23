<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppCallingPermissionResponseActions;
use \InfobipSDK\Enums\N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980CallingPermissionStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppCallingPermissionResponse extends DTO
{
    #[Required]
    public N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppCallingPermissionResponseActions $actions;

    public string $expirationTime;

    #[Required]
    public N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980CallingPermissionStatus $status;
}
