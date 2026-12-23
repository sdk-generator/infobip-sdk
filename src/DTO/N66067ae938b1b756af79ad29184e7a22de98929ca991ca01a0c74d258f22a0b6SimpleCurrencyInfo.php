<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N66067ae938b1b756af79ad29184e7a22de98929ca991ca01a0c74d258f22a0b6SimpleCurrencyInfo extends DTO
{
    public string $code;

    public string $currencyName;

    #[Format('int32')]
    public int $id;

    public string $symbol;
}
