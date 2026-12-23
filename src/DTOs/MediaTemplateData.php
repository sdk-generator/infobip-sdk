<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MediaTemplateDataButtons;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class MediaTemplateData extends DTO
{
    #[RequestOnly]
    public MediaTemplateBodyContent $body;

    #[RequestOnly]
    public MediaTemplateDataButtons $buttons;

    #[RequestOnly]
    public MediaTemplateHeaderContent $header;
}
