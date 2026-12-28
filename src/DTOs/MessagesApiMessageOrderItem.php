<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOrderItem extends DTO
{
    #[Required, Range(min: 0)]
    public float $amount;

    public MessagesApiMessageOrderImporter $importer;

    #[Required, Length(min: 1)]
    public string $name;

    #[Format('int32'), Range(min: 1)]
    public int $quantity;

    public string $retailerId;

    #[Range(min: 0)]
    public float $saleAmount;
}
