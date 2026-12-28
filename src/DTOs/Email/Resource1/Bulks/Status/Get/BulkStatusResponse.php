<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\Bulks\Status\Get;

use \InfobipSDK\Collections\BulkStatusInfoArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkStatusResponse extends DTO
{
    #[Required]
    public BulkStatusInfoArray $bulks;

    #[Required]
    public string $externalBulkId;
}
