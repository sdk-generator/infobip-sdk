<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\TemplateCardContent;

use \InfobipSDK\DTOs\{TemplateQuickReplyButtonContent, TemplateUrlButtonContent};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['QUICK_REPLY' => TemplateQuickReplyButtonContent::class, 'URL' => TemplateUrlButtonContent::class])]
    protected TemplateQuickReplyButtonContent|TemplateUrlButtonContent $type;
}
