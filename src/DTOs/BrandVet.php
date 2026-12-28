<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{BrandVetStatus, VettingProvider, VettingType};
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class BrandVet extends DTO
{
    #[ResponseOnly]
    public string $brandId;

    #[ResponseOnly]
    public string $enhancedVettedDate;

    #[ResponseOnly]
    public bool $imported;

    public VettingProvider $importedVetProvider;

    #[ResponseOnly]
    public int $score;

    public BrandVetStatus $status;

    #[Required]
    public VettingType $type;

    #[ResponseOnly]
    public string $vetId;

    #[ResponseOnly]
    public string $vettedDate;
}
