<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type19;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaV1PhoneNumberButtonApiData extends DTO
{
    #[Required, Length(min: 0, max: 25)]
    public string $text;

    public Type19 $type;

    #[Length(min: 1)]
    public string $phoneNumber;
}
