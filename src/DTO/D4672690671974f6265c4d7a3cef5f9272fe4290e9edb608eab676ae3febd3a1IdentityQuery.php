<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType;
use \SDKRuntime\Models\DTO;

final class D4672690671974f6265c4d7a3cef5f9272fe4290e9edb608eab676ae3febd3a1IdentityQuery extends DTO
{
    public string $identifier;

    public string $sender;

    public N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType $type;
}
