<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType;
use \SDKRuntime\Models\DTO;

final class N6e5093188ef762ccf12b90d36e576ec662722c76b160603b886937148ee4174fBatchTagEntryQuery extends DTO
{
    public string $identifier;

    public string $sender;

    public N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27PersonUniqueFieldType $type;
}
