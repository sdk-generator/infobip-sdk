<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Whatsapp\Resource2\Senders\BySender\Templates\Get;

use \InfobipSDK\Collections\Whatsapp\Resource2\Senders\BySender\Templates\Get\TemplatesApiResponse\Templates;
use \SDKRuntime\Models\DTO;

final class TemplatesApiResponse extends DTO
{
    public Templates $templates;
}
