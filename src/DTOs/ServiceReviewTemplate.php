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

    #[Required]
    public CompactButtons $buttons;

    #[Required]
    public Logo $logo;

    public Paragraph $paragraph;

    #[Required]
    public Rating $rating;

    #[Required]
    public Title $title;
}
