<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AudienceUsersRequestData;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AudienceUsersRequest extends DTO
{
    #[Required, Items(min: 1, max: 10000)]
    public AudienceUsersRequestData $data;
}
