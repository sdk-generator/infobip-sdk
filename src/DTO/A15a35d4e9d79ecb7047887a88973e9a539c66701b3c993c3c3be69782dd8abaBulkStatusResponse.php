<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class A15a35d4e9d79ecb7047887a88973e9a539c66701b3c993c3c3be69782dd8abaBulkStatusResponse extends DTO
{
    public string $bulkId;

    #[Required]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630BulkStatus $status;
}
