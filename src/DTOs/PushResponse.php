<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushBulkResponseArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PushResponse extends DTO
{
    #[Required]
    public PushBulkResponseArray $bulks;
}
