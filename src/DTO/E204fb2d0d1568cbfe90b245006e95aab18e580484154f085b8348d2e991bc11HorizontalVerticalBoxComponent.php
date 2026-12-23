<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11HorizontalVerticalBoxComponentContents;
use \InfobipSDK\Enums\{
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ComponentType,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxLayout,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing
};
use \SDKRuntime\Attributes\{Discriminator, Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11HorizontalVerticalBoxComponent extends DTO
{
    #[Discriminator('type', ['MESSAGE' => E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MessageButtonAction::class, 'POSTBACK' => E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11PostbackButtonAction::class, 'URI' => E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11UriButtonAction::class])]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MessageButtonAction|E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11PostbackButtonAction|E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11UriButtonAction $action;

    #[Required, Items(min: 1)]
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11HorizontalVerticalBoxComponentContents $contents;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    #[Required]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxLayout $layout;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing $margin;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing $spacing;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11ComponentType $type;
}
