<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbInboundListPickerContentListPickerSelectedItems;
use \InfobipSDK\Enums\AppleMfbInboundListPickerContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundListPickerContent extends DTO
{
    public AppleMfbInboundListPickerContentType $type;

    public Context2 $context;

    public AppleMfbInboundListPickerContentListPickerSelectedItems $listPickerSelectedItems;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
