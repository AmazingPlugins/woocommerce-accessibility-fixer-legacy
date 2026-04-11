<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Fixers;

class Form_Label_Fixer implements Fixer_Interface
{
    public function getKey(): string { return 'form_label'; }
    public function isFree(): bool { return false; }

    public function apply(): bool
    {
        add_filter('the_content', function ($content) {
            $dom = new \DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));
            $xpath = new \DOMXPath($dom);

            $inputs = $xpath->query('//input[not(@aria-label) and not(@aria-labelledby) and not(ancestor::label)]');
            foreach ($inputs as $input) {
                $type = strtolower($input->getAttribute('type'));
                if (in_array($type, ['hidden', 'submit', 'button', 'reset', 'image'], true)) {
                    continue;
                }
                $placeholder = $input->getAttribute('placeholder');
                if ($placeholder) {
                    $input->setAttribute('aria-label', $placeholder);
                }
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
