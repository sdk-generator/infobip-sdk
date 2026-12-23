<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MatchModel;
use \SDKRuntime\Models\DTO;

final class CheckNationalIdentityNumberResponse200 extends DTO
{
    public MatchModel $match;

    public string $token;
}
