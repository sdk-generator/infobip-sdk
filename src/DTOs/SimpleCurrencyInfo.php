<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SimpleCurrencyInfo extends DTO
{
    public string $code;

    public string $currencyName;

    #[Format('int32')]
    public int $id;

    public string $symbol;
}
