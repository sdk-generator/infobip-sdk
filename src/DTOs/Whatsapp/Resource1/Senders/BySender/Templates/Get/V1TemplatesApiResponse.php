<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Whatsapp\Resource1\Senders\BySender\Templates\Get;

use \InfobipSDK\Collections\TemplateResponseArray;
use \SDKRuntime\Models\DTO;

final class V1TemplatesApiResponse extends DTO
{
    public TemplateResponseArray $templates;
}
