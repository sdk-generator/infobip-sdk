<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PaymentRequestTemplateParagraphs;
use \InfobipSDK\Enums\{TemplateTag, ZbsTemplateType};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class PaymentRequestTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    public CompactButtons $buttons;

    public Logo $logo;

    #[Items(min: 1, max: 4)]
    public PaymentRequestTemplateParagraphs $paragraphs;

    public Payment2 $payment;

    public Table $table;

    public TemplateTag $tag;

    public Title $title;
}
