<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    MessagesApiMessageCardOptionsAlignmentEnum, MessagesApiMessageCardOptionsHeightEnum,
    MessagesApiMessageCardOptionsOrientationEnum
};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageCardOptions extends DTO
{
    public MessagesApiMessageCardOptionsAlignmentEnum $alignment;

    public MessagesApiMessageCardOptionsHeightEnum $height;

    public MessagesApiMessageCardOptionsOrientationEnum $orientation;
}
