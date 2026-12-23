<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessVertical;
use \SDKRuntime\Attributes\{Items, Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoRequest extends DTO
{
    #[Length(min: 0, max: 130)]
    public string $about;

    #[Length(min: 0, max: 256)]
    public string $address;

    #[Length(min: 0, max: 512)]
    public string $description;

    #[Length(min: 0, max: 128)]
    public string $email;

    #[Pattern(''), Length(min: 0, max: 2048)]
    public string $logoUrl;

    public N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessVertical $vertical;

    #[Items(min: 0, max: 2)]
    public Strings $websites;
}
