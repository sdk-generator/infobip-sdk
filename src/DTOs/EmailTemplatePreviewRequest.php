<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailTemplatePreviewRequestPlaceholders;
use \SDKRuntime\Models\DTO;

final class EmailTemplatePreviewRequest extends DTO
{
    public EmailTemplatePreviewRequestPlaceholders $placeholders;
}
