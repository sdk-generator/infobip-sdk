<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsOrderItem extends DTO
{
    #[Required]
    public InteractiveOrderDetailsAmount $amount;

    public InteractiveOrderDetailsImporterAddress $importerAddress;

    public string $importerName;

    #[Required, Length(min: 1, max: 60)]
    public string $name;

    public string $originCountry;

    #[Required, Format('int32'), Range(min: 1)]
    public int $quantity;

    #[Required, Length(min: 1)]
    public string $retailerId;

    public InteractiveOrderDetailsAmount $saleAmount;
}
