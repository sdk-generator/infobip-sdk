<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineNotificationContainer;

use \InfobipSDK\Enums\ActionActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UriAction extends DTO
{
    public ActionActionType $type;

    public AltUri $altUri;

    #[Required, Length(min: 0, max: 20)]
    public string $label;

    #[Required, Length(min: 0, max: 1000)]
    public string $uri;
}
