<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\BusinessVertical;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessInfoResponse extends DTO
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
    public BusinessVertical $vertical;

    #[Required]
    public Strings $websites;
}
