<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\VoucherTemplateParagraphs;
use \InfobipSDK\Enums\{TemplateTag, ZbsTemplateType};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class VoucherTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    public CompactButtons $buttons;

    public Images2 $image;

    public Logo $logo;

    #[Items(min: 1, max: 4)]
    public VoucherTemplateParagraphs $paragraphs;

    public Table $table;

    public TemplateTag $tag;

    public Title $title;

    public Voucher $voucher;
}
