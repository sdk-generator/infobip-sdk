<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Paragraph;
use \TypedArray\TypedCollection;

final class CustomTemplateParagraphs extends TypedCollection
{
    protected Paragraph $type;
}
