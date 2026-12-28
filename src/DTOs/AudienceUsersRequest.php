<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AudienceUserArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AudienceUsersRequest extends DTO
{
    #[Required, Length(min: 1, max: 10000)]
    public AudienceUserArray $data;
}
