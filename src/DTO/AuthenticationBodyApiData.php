<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AuthenticationBodyApiData extends DTO
{
    public bool $addSecurityRecommendation;
}
