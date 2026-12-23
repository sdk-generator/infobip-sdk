<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AppleMfbInboundListPickerContentListPickerSelectedItems;
use \InfobipSDK\Enums\AppleMfbInboundMessageContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundListPickerContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public Context2 $context;

    public AppleMfbInboundListPickerContentListPickerSelectedItems $listPickerSelectedItems;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
