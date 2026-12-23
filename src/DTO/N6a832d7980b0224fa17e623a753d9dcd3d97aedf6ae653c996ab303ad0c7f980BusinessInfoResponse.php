<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessVertical;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessInfoResponse extends DTO
{
    #[Required]
    public string $about;

    #[Required]
    public string $address;

    #[Required]
    public string $description;

    #[Required]
    public string $displayName;

    #[Required]
    public string $email;

    #[Required]
    public N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980BusinessVertical $vertical;

    #[Required]
    public Strings $websites;
}
