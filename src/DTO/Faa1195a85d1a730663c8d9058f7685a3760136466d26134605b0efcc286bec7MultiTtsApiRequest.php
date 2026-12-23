<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Faa1195a85d1a730663c8d9058f7685a3760136466d26134605b0efcc286bec7MultiTtsApiRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Faa1195a85d1a730663c8d9058f7685a3760136466d26134605b0efcc286bec7MultiTtsApiRequest extends DTO
{
    #[Required, Items(min: 1)]
    public Faa1195a85d1a730663c8d9058f7685a3760136466d26134605b0efcc286bec7MultiTtsApiRequestMessages $messages;
}
