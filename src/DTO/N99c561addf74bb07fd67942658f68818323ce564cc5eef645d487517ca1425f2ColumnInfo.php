<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2ColumnDataType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2ColumnInfo extends DTO
{
    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2ColumnDataType $columnDataType;

    #[Required]
    public string $columnName;
}
