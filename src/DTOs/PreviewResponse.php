<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PreviewArray;
use \SDKRuntime\Models\DTO;

final class PreviewResponse extends DTO
{
    public string $originalText;

    public PreviewArray $previews;
}
