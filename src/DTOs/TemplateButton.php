<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ButtonType2;
use \SDKRuntime\Models\DTO;

final class TemplateButton extends DTO
{
    public string $content;

    public string $title;

    public ButtonType2 $type;
}
