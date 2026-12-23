<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181ResponseEnvelopeMessageResponseaa7b04b7716de32d;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181ResponseEnvelopeMessageResponse702ec219a7cb968e extends DTO
{
    public string $bulkId;

    #[Required]
    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181ResponseEnvelopeMessageResponseaa7b04b7716de32d $messages;
}
