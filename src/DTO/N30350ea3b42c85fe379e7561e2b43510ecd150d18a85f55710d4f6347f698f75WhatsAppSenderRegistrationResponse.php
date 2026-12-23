<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75WhatsAppSenderRegistrationStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75WhatsAppSenderRegistrationResponse extends DTO
{
    #[Required]
    public N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75WhatsAppSenderRegistrationStatus $status;
}
