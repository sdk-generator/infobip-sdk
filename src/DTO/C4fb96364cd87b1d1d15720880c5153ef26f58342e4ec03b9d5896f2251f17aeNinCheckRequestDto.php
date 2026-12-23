<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\DocumentType2;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNinCheckRequestDto extends DTO
{
    #[Required]
    public bool $consentGranted;

    public DocumentType2 $documentType;

    #[Required, Length(min: 1, max: 50)]
    public string $nationalId;

    #[Required]
    public string $phoneNumber;
}
