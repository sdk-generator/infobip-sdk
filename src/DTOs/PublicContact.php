<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PublicContact extends DTO
{
    #[Required, Length(min: 0, max: 254)]
    public string $email;

    #[Required, Length(min: 0, max: 100)]
    public string $firstName;

    #[Required, Length(min: 0, max: 100)]
    public string $lastName;

    #[Required]
    public string $phoneNumber;

    #[Required]
    public string $title;
}
