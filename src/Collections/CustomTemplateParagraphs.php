<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Paragraph;
use \TypedArray\TypedCollection;

final class CustomTemplateParagraphs extends TypedCollection
{
    protected Paragraph $type;
}
