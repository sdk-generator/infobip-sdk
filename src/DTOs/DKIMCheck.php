<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DKIMCheck extends DTO
{
    #[Required]
    public Strings $domains;

    #[Required]
    public string $result;
}
