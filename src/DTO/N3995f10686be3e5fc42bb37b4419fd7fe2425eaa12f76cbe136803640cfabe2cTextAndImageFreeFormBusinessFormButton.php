<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cRichContentFreeFormButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cTextAndImageFreeFormBusinessFormButton extends DTO
{
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cRichContentFreeFormButtonType $type;

    #[Length(min: 1)]
    public string $businessFormKey;

    #[Length(min: 1, max: 14)]
    public string $name;
}
