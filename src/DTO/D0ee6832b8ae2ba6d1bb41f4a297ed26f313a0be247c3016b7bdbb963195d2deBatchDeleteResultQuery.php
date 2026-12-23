<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType;
use \SDKRuntime\Models\DTO;

final class D0ee6832b8ae2ba6d1bb41f4a297ed26f313a0be247c3016b7bdbb963195d2deBatchDeleteResultQuery extends DTO
{
    public string $identifier;

    public string $sender;

    public N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType $type;
}
