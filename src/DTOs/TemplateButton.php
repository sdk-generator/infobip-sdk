<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Zalo\Resource1\Sender\BySender\Templates\Get\ButtonType;
use \SDKRuntime\Models\DTO;

final class TemplateButton extends DTO
{
    public string $content;

    public string $title;

    public ButtonType $type;
}
