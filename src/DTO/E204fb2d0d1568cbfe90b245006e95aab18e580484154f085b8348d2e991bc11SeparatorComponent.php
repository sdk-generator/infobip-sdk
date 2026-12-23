<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ComponentType,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing
};
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11SeparatorComponent extends DTO
{
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ComponentType $type;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing $margin;
}
