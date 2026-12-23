<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75NumberType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75PhoneNumberRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $countryCode;

    #[Required, Length(min: 1)]
    public string $displayName;

    #[Required]
    public string $locale;

    #[Required, Length(min: 1)]
    public string $phoneNumber;

    #[Required]
    public N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75NumberType $type;
}
