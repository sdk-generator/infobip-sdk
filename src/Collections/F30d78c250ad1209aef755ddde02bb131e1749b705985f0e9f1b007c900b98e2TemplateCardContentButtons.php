<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateQuickReplyButtonContent,
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateUrlButtonContent
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateCardContentButtons extends TypedCollection
{
    #[Discriminator('type', ['QUICK_REPLY' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateQuickReplyButtonContent::class, 'URL' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateUrlButtonContent::class])]
    protected F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateQuickReplyButtonContent|F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateUrlButtonContent $type;
}
