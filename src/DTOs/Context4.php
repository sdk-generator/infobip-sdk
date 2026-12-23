<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Context4 extends DTO
{
    public string $from;

    public string $groupId;

    public string $id;

    public ReferredProduct2 $referredProduct;
}
