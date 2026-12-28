<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ContextNodeArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RetrieveContextApiResponse extends DTO
{
    #[Required]
    public ContextNodeArray $contexts;
}
