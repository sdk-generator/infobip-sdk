<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Paragraph;
use \TypedArray\TypedCollection;

final class PaymentRequestTemplateParagraphs extends TypedCollection
{
    protected Paragraph $type;
}
