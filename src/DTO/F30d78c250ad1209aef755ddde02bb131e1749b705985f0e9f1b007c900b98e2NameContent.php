<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2NameContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $firstName;

    #[Required, Length(min: 1)]
    public string $formattedName;

    public string $lastName;

    public string $middleName;

    public string $namePrefix;

    public string $nameSuffix;
}
