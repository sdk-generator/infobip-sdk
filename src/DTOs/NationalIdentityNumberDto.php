<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NationalIdentityNumberDto extends DTO
{
    public string $documentType;

    #[Length(min: 1)]
    public string $nationalId;
}
