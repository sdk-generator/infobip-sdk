<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14SelectPageItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $identifier;

    public string $imageIdentifier;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Required, Length(min: 0, max: 200)]
    public string $title;

    #[Required, Length(min: 0, max: 200)]
    public string $value;
}
