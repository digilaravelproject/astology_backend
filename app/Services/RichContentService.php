<?php

namespace App\Services;

use App\Helpers\MediaHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RichContentService
{
    /**
     * Allowlisted storage subfolders for inline editor uploads (prevents path traversal).
     */
    public const ALLOWED_FOLDERS = [
        'blogs' => 'blogs/content',
        'remedies' => 'remedies/content',
        'pages' => 'pages/content',
        'notices' => 'notices/content',
        'astrologers' => 'astrologers/content',
        'general' => 'editor/content',
    ];

    /**
     * Store an SEO-named inline content image inside an allowlisted folder.
     *
     * @return array{url: string, path: string, filename: string}
     */
    public function storeInlineImage(UploadedFile $file, string $seoName, string $folder = 'general'): array
    {
        $folderKey = array_key_exists($folder, self::ALLOWED_FOLDERS) ? $folder : 'general';
        $storagePath = self::ALLOWED_FOLDERS[$folderKey];
        $cleanName = trim($seoName) !== '' ? trim($seoName) : 'surya-path-content';

        $path = MediaHelper::optimizeAndStoreSeoImage($file, $storagePath, $cleanName);

        return [
            'url' => MediaHelper::getFullUrl($path) ?? Storage::url($path),
            'path' => $path,
            'filename' => basename($path),
        ];
    }

    /**
     * Strip dangerous tags, inline event handlers, and javascript: URIs from HTML.
     */
    public function sanitizeHtml(string $html): string
    {
        if ($html === '') {
            return '';
        }

        // Remove script/style/iframe/object/embed blocks
        $clean = preg_replace('/<(script|style|iframe|object|embed|applet)\b[^>]*>.*?<\/\1>/is', '', $html) ?? $html;
        $clean = preg_replace('/<(script|style|iframe|object|embed|applet)\b[^>]*\/?>/is', '', $clean) ?? $clean;

        // Remove inline event handlers (onclick, onerror, onload, etc.)
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;

        // Neutralize javascript: / vbscript: URIs in href/src
        $clean = preg_replace('/\b(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript):[^"\']*\2/i', '$1=$2#$2', $clean) ?? $clean;

        return $clean;
    }

    /**
     * Format stored rich HTML for safe frontend display (optional TOC, responsive tables, auto-links, Quick Answer pill).
     *
     * @return array{html: string, toc: array<int, array{level: string, id: string, label: string}>}
     */
    public function formatForDisplay(string $rawHtml, bool $buildToc = false): array
    {
        $html = $this->sanitizeHtml($rawHtml);
        $toc = [];

        if ($buildToc) {
            $html = preg_replace_callback('/<(h[23])([^>]*)>(.*?)<\/\1>/is', function ($m) use (&$toc) {
                $tag = strtolower($m[1]);
                $attrs = $m[2];
                $inner = $m[3];
                $plain = trim(strip_tags(html_entity_decode($inner, ENT_QUOTES, 'UTF-8')));
                if ($plain === '') {
                    return $m[0];
                }
                $slug = Str::slug($plain) ?: 'section-' . (count($toc) + 1);
                $base = $slug;
                $i = 2;
                while (collect($toc)->contains('id', $slug)) {
                    $slug = $base . '-' . $i++;
                }
                $toc[] = ['level' => $tag, 'id' => $slug, 'label' => $plain];
                if (!str_contains($attrs, 'id=')) {
                    $attrs .= ' id="' . $slug . '"';
                }
                return "<{$tag}{$attrs}>{$inner}</{$tag}>";
            }, $html) ?? $html;
        }

        // Wrap raw <table> elements in a horizontal scroll container for mobile safety
        $html = preg_replace(
            '/(?<!sp-table-scroll">)\s*(<table\b[^>]*>.*?<\/table>)/is',
            '<div class="sp-table-scroll">$1</div>',
            $html
        ) ?? $html;

        // Auto-link plain http(s) URLs in text nodes (skipping existing <a> tags and HTML attributes)
        $parts = preg_split('/(<a\b[^>]*>.*?<\/a>|<[^>]+>)/is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (is_array($parts)) {
            foreach ($parts as $idx => $part) {
                if ($idx % 2 === 0 && str_contains($part, 'http')) {
                    $parts[$idx] = preg_replace(
                        '/(https?:\/\/[^\s<>"\'\)]+)/i',
                        '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>',
                        $part
                    ) ?? $part;
                }
            }
            $html = implode('', $parts);
        }

        // Highlight standalone "Quick Answer" heading/label inside prose
        $html = preg_replace(
            '/<(p|div|h[34])([^>]*)>\s*(?:<(?:strong|b)>)?\s*Quick Answer\s*:?\s*(?:<\/(?:strong|b)>)?\s*<\/\1>/i',
            '<div class="sp-quick-answer-label">Quick Answer</div>',
            $html
        ) ?? $html;

        return [
            'html' => $html,
            'toc' => $toc,
        ];
    }
}
