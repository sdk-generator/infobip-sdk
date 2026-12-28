<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\VideoFilterModeApiModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BackgroundBlurSettingsApiModel extends DTO
{
    public BackgroundFileMetadataApiModel $fileMetadata;

    #[Required]
    public VideoFilterModeApiModel $mode;
}
