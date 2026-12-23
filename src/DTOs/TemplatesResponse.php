<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplatesResponseTemplates;
use \SDKRuntime\Models\DTO;

final class TemplatesResponse extends DTO
{
    public TemplatesResponseTemplates $templates;
}
