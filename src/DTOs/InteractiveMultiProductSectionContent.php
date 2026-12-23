<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveMultiProductSectionContent extends DTO
{
    #[Required, Items(min: 1)]
    public Strings $productRetailerIds;

    #[Length(min: 0, max: 24)]
    public string $title;
}
