<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\Enums\ActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UriAction extends DTO
{
    public ActionType $type;

    public AltUri $altUri;

    #[Required, Length(min: 0, max: 20)]
    public string $label;

    #[Required, Length(min: 0, max: 1000)]
    public string $uri;
}
