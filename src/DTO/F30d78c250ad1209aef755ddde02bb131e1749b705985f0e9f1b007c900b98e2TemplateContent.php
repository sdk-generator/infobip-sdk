<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $language;

    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateDataContent $templateData;

    #[Required, Pattern('[a-z0-9_]+$'), Length(min: 1, max: 512)]
    public string $templateName;
}
