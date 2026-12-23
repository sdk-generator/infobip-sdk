<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PreviewResponsePreviews;
use \SDKRuntime\Models\DTO;

final class PreviewResponse extends DTO
{
    public string $originalText;

    public PreviewResponsePreviews $previews;
}
