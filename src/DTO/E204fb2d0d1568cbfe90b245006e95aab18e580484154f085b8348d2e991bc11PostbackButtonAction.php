<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11PostbackButtonAction extends DTO
{
    #[Length(min: 0, max: 20)]
    public string $label;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5ActionType $type;

    #[Length(min: 0, max: 300)]
    public string $data;

    #[Length(min: 0, max: 300)]
    public string $displayText;
}
