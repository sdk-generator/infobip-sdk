<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Context extends DTO
{
    #[RequestOnly]
    public string $from;

    #[RequestOnly]
    public string $id;

    public N033803db88cada38464c4e86c919c67cee20aa369072ec632b1c62ea0cc27514ReferredProduct $referredProduct;
}
