<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866VideoFilterModeApiModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866BackgroundBlurSettingsApiModel extends DTO
{
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866BackgroundFileMetadataApiModel $fileMetadata;

    #[Required]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866VideoFilterModeApiModel $mode;
}
