<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ContactInformationTypeV3;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ContactInformationV3 extends DTO
{
    #[Required, Length(min: 0, max: 255)]
    public string $identifier;

    public bool $primary;

    #[Length(min: 0, max: 255)]
    public string $sender;

    #[Required]
    public ContactInformationTypeV3 $type;
}
