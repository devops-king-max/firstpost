<?php

declare(strict_types=1);

namespace App\Services\AiImage;

use App\Enums\AiImage\Size;
use App\Exceptions\AiImage\InvalidDesignException;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

/**
 * Takes the SVG out of an AI answer and accepts only plain drawing: the text comes from a prompt anybody in the
 * workspace may write, so nothing in it may load a file, reach the network or run code when it is drawn.
 */
class SvgSanitizer
{
    public const int MAX_BYTES = 200_000;

    private const int MAX_ELEMENTS = 5_000;

    private const string SVG_NAMESPACE = 'http://www.w3.org/2000/svg';

    /** @var list<string> */
    private const array ELEMENTS = [
        'svg', 'g', 'defs', 'title', 'desc', 'symbol', 'use',
        'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon',
        'text', 'tspan', 'textPath',
        'linearGradient', 'radialGradient', 'stop', 'pattern', 'clipPath', 'mask', 'marker',
        'filter', 'feGaussianBlur', 'feOffset', 'feMerge', 'feMergeNode', 'feDropShadow', 'feFlood', 'feComposite', 'feBlend', 'feColorMatrix',
    ];

    public function clean(string $answer, Size $size): string
    {
        $document = $this->parse($this->extract($answer));
        $root = $document->documentElement;

        if (! $root instanceof DOMElement || $root->localName !== 'svg') {
            throw new InvalidDesignException('The answer is not an SVG.');
        }

        if ($document->getElementsByTagName('*')->length > self::MAX_ELEMENTS) {
            throw new InvalidDesignException('The drawing has too many elements.');
        }

        $this->cleanElement($root);

        if (! $root->hasAttribute('viewBox')) {
            $root->setAttribute('viewBox', "0 0 {$size->width()} {$size->height()}");
        }

        $root->setAttribute('width', (string) $size->width());
        $root->setAttribute('height', (string) $size->height());

        return (string) $document->saveXML($root);
    }

    /**
     * The `<svg>…</svg>` of the answer, without a Markdown fence or a sentence around it.
     */
    private function extract(string $answer): string
    {
        $start = strpos($answer, '<svg');
        $end = strrpos($answer, '</svg>');

        if ($start === false || $end === false || $end < $start) {
            throw new InvalidDesignException('The answer holds no complete SVG.');
        }

        $svg = substr($answer, $start, $end - $start + strlen('</svg>'));

        if (strlen($svg) > self::MAX_BYTES) {
            throw new InvalidDesignException('The SVG is too large.');
        }

        // Entities are only declared in a DOCTYPE, which can also read files.
        if (Str::contains($svg, ['<!DOCTYPE', '<!ENTITY', '<?'], ignoreCase: true)) {
            throw new InvalidDesignException('The SVG declares a document type.');
        }

        return $svg;
    }

    private function parse(string $svg): DOMDocument
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);

        try {
            $loaded = $document->loadXML($svg, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        if (! $loaded) {
            throw new InvalidDesignException('The SVG is not valid XML.');
        }

        return $document;
    }

    private function cleanElement(DOMElement $element): void
    {
        if ($element->namespaceURI !== self::SVG_NAMESPACE || ! in_array($element->localName, self::ELEMENTS, true)) {
            throw new InvalidDesignException("The SVG uses <{$element->nodeName}>, which is not allowed.");
        }

        $this->cleanAttributes($element);

        foreach (iterator_to_array($element->childNodes) as $child) {
            $this->cleanChild($element, $child);
        }
    }

    private function cleanChild(DOMElement $parent, DOMNode $child): void
    {
        if ($child instanceof DOMElement) {
            $this->cleanElement($child);

            return;
        }

        if (! in_array($child->nodeType, [XML_TEXT_NODE, XML_CDATA_SECTION_NODE], true)) {
            $parent->removeChild($child);
        }
    }

    private function cleanAttributes(DOMElement $element): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            if (! $this->isSafeAttribute((string) $attribute->localName, (string) $attribute->prefix, (string) $attribute->value)) {
                $element->removeAttributeNode($attribute);
            }
        }
    }

    /**
     * A reference may only point inside the drawing (`#gradient`). A backslash could spell `url(` past the check.
     */
    private function isSafeAttribute(string $name, string $prefix, string $value): bool
    {
        if (Str::startsWith(Str::lower($name), 'on') || Str::contains($value, ['\\', '@import'], ignoreCase: true)) {
            return false;
        }

        if ($name === 'href') {
            return preg_match('/^#[\w.-]+$/', $value) === 1;
        }

        if ($prefix !== '') {
            return $prefix === 'xml' && $name === 'space';
        }

        $references = preg_match_all('/url\s*\(/i', $value);
        $internal = preg_match_all('/url\s*\(\s*["\']?#[\w.-]+["\']?\s*\)/i', $value);

        return $references === $internal;
    }
}
