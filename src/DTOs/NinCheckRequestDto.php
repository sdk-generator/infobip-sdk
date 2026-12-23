<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\NinCheckRequestDtoDocumentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class NinCheckRequestDto extends DTO
{
    #[Required]
    public bool $consentGranted;

    public NinCheckRequestDtoDocumentType $documentType;

    #[Required, Length(min: 1, max: 50)]
    public string $nationalId;

    #[Required]
    public string $phoneNumber;
}
