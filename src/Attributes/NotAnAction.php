<?php

declare(strict_types=1);

namespace Nip\Controllers\Attributes;

use Attribute;

/**
 * Marks a public controller method that must not be opened as a page.
 *
 * Meant for the helper methods of traits: a trait method counts as a method of the
 * controller that uses it, so without this mark a URL could call it.
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class NotAnAction
{
}
