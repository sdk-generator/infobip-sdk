<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ResponseEnvelopeMessageResponsedb1ab390fa2fa10e;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ResponseEnvelopeMessageResponsee08b2f2a5ad1f1ab extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ResponseEnvelopeMessageResponsedb1ab390fa2fa10e $messages;
}
