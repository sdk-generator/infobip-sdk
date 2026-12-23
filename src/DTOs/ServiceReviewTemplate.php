<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZbsTemplateType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ServiceReviewTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    public CompactButtons $buttons;

    public Logo $logo;

    public Paragraph $paragraph;

    public Rating $rating;

    public Title $title;
}
