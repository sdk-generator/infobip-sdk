<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cResponseEnvelopeMessageResponseM341fcf12fc111b3e;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cResponseEnvelopeMessageResponseM7e891df1796311bd extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cResponseEnvelopeMessageResponseM341fcf12fc111b3e $messages;
}
