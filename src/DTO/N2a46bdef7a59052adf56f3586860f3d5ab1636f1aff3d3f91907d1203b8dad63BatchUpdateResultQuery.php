<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType;
use \SDKRuntime\Models\DTO;

final class N2a46bdef7a59052adf56f3586860f3d5ab1636f1aff3d3f91907d1203b8dad63BatchUpdateResultQuery extends DTO
{
    public string $identifier;

    public string $sender;

    public N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType $type;
}
