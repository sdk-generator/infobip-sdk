<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplatePositionalBodyContent extends DTO
{
    #[Required]
    public string $type;

    public Strings $placeholders;
}
