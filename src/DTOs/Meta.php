<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class Meta extends DTO
{
    public string $credential_authorization_jwt;

    public Strings $vct_values;
}
