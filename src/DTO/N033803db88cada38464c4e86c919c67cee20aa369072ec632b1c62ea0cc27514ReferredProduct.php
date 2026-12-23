<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N033803db88cada38464c4e86c919c67cee20aa369072ec632b1c62ea0cc27514ReferredProduct extends DTO
{
    #[Length(min: 0)]
    public string $catalogId;

    #[Length(min: 0)]
    public string $productRetailerId;
}
