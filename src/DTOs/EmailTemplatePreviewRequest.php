<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailTemplatePreviewRequest\Placeholders;
use \SDKRuntime\Models\DTO;

final class EmailTemplatePreviewRequest extends DTO
{
    public Placeholders $placeholders;
}
