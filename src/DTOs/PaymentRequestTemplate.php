<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ParagraphArray;
use \InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Templates\Get\Payment;
use \InfobipSDK\Enums\{TemplateTag, ZbsTemplateType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentRequestTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    #[Required]
    public CompactButtons $buttons;

    #[Required]
    public Logo $logo;

    #[Length(min: 1, max: 4)]
    public ParagraphArray $paragraphs;

    #[Required]
    public Payment $payment;

    public Table $table;

    public TemplateTag $tag;

    #[Required]
    public Title $title;
}
