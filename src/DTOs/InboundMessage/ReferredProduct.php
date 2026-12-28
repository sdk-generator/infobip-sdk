<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\InboundMessage;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ReferredProduct extends DTO
{
    #[Length(min: 0)]
    public string $catalogId;

    #[Length(min: 0)]
    public string $productRetailerId;
}
