<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ParagraphArray;
use \InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Templates\Get\Images;
use \InfobipSDK\Enums\{TemplateTag, ZbsTemplateType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class VoucherTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    #[Required]
    public CompactButtons $buttons;

    public Images $image;

    public Logo $logo;

    #[Length(min: 1, max: 4)]
    public ParagraphArray $paragraphs;

    public Table $table;

    #[Required]
    public TemplateTag $tag;

    #[Required]
    public Title $title;

    #[Required]
    public Voucher $voucher;
}
