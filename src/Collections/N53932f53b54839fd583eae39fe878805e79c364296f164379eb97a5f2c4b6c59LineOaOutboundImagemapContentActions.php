<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageImagemapAction,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriImagemapAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaOutboundImagemapContentActions extends TypedCollection
{
    #[Discriminator('type', ['MESSAGE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageImagemapAction::class, 'URI' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriImagemapAction::class])]
    protected N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageImagemapAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriImagemapAction $type;
}
