<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveMultiProductSectionContent extends DTO
{
    #[Required, Items(min: 1)]
    public Strings $productRetailerIds;

    #[Length(min: 0, max: 24)]
    public string $title;
}
