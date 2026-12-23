<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class HtmlContentSanitizer
{
    public static function sanitize(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->allowRelativeLinks()
            ->allowLinkSchemes(['https', 'http', 'mailto'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer');

        return (new HtmlSanitizer($config))->sanitize($html);
    }

    /**
     * @param  array<string, mixed>|list<mixed>|null  $content
     * @return array<string, mixed>|list<mixed>|null
     */
    public static function sanitizeBlocks(mixed $content): mixed
    {
        if (! is_array($content)) {
            return $content;
        }

        foreach ($content as $key => $block) {
            if (! is_array($block)) {
                continue;
            }

            $type = $block['type'] ?? null;
            $data = is_array($block['data'] ?? null) ? $block['data'] : [];

            if (in_array($type, ['paragraph', 'heading', 'text'], true) && isset($data['content']) && is_string($data['content'])) {
                $data['content'] = $type === 'paragraph'
                    ? self::sanitize($data['content'])
                    : trim(strip_tags($data['content']));
                $block['data'] = $data;
                $content[$key] = $block;
            }
        }

        return $content;
    }
}
