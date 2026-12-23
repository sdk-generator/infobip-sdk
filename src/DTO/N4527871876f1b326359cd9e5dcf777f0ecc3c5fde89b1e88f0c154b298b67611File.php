<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14FileFormat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611File extends DTO
{
    public string $creationTime;

    public int $duration;

    public string $expirationTime;

    #[Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14FileFormat $fileFormat;

    public string $id;

    #[Required]
    public string $name;

    public int $size;
}
