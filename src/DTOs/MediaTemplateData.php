<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MediaTemplateButtonContentArray;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class MediaTemplateData extends DTO
{
    #[RequestOnly]
    public MediaTemplateBodyContent $body;

    #[RequestOnly]
    public MediaTemplateButtonContentArray $buttons;

    #[RequestOnly]
    public MediaTemplateHeaderContent $header;
}
