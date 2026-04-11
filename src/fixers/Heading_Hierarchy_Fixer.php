<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Heading_Hierarchy_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'heading_hierarchy'; }
    public function isFree(): bool { return false; }

    public function apply(): bool
    {
        add_filter('the_content', function ($content) {
            $dom = new \DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));
            $xpath = new \DOMXPath($dom);

            $headings = $xpath->query('//h4|//h5|//h6');
            foreach ($headings as $h) {
                $tagName = strtolower($h->tagName);
                $text = $h->textContent;
                $newTag = $dom->createElement('h3');
                $newTag->textContent = $text;
                foreach ($h->attributes as $attr) {
                    $newTag->setAttribute($attr->name, $attr->value);
                }
                $h->parentNode->replaceChild($newTag, $h);
            }

            return $dom->saveHTML();
        });
        return true;
    }

    public function revert(): bool
    {
        return true;
    }
}
