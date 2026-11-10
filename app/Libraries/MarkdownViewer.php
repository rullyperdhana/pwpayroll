<?php

namespace App\Libraries;

/**
 * MarkdownViewer
 *
 * Pure-PHP Markdown to HTML renderer & Table of Contents (TOC) extractor
 * for displaying MANUAL_BOOK_PROBIS.md, README.md, and CHANGELOG.md
 * directly inside the PW-PAYROLL administration interface without opening GitHub.
 */
class MarkdownViewer
{
    /**
     * Render a Markdown file from disk into HTML and structured TOC.
     *
     * @param string $filePath
     * @return array{html: string, toc: array<int, array{level: int, text: string, id: string}>, updated_at: string, size_kb: float}
     */
    public static function renderFile(string $filePath): array
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            return [
                'html'       => '<div class="alert alert-warning">Berkas dokumentasi tidak ditemukan: <code>' . htmlspecialchars(basename($filePath)) . '</code></div>',
                'toc'        => [],
                'updated_at' => '-',
                'size_kb'    => 0.0,
            ];
        }

        $raw   = (string) file_get_contents($filePath);
        $mtime = filemtime($filePath);
        $size  = filesize($filePath);

        $dt = new \DateTime('@' . ($mtime ?: time()));
        $dt->setTimezone(new \DateTimeZone('Asia/Makassar'));

        $parsed = self::parse($raw);

        return [
            'html'       => $parsed['html'],
            'toc'        => $parsed['toc'],
            'updated_at' => $dt->format('d M Y H:i') . ' WITA',
            'size_kb'    => round(($size ?: 0) / 1024, 1),
        ];
    }

    /**
     * Parse raw Markdown text into HTML and TOC items.
     *
     * @param string $markdown
     * @return array{html: string, toc: array<int, array{level: int, text: string, id: string}>}
     */
    public static function parse(string $markdown): array
    {
        $markdown = str_replace(["\r\n", "\r"], "\n", $markdown);
        $lines    = explode("\n", $markdown);

        $htmlParts = [];
        $toc       = [];
        $usedIds   = [];

        $inCodeBlock = false;
        $codeLang    = '';
        $codeBuffer  = [];

        $inTable     = false;
        $tableBuffer = [];

        $inList      = false;
        $listType    = 'ul';
        $listBuffer  = [];

        $inQuote     = false;
        $quoteBuffer = [];

        $flushList = function () use (&$inList, &$listType, &$listBuffer, &$htmlParts) {
            if (! $inList) {
                return;
            }
            $itemsHtml = '';
            foreach ($listBuffer as $item) {
                $itemsHtml .= '<li>' . self::parseInline($item) . '</li>';
            }
            $htmlParts[] = "<{$listType} class=\"md-list\">{$itemsHtml}</{$listType}>";
            $inList      = false;
            $listBuffer  = [];
        };

        $flushQuote = function () use (&$inQuote, &$quoteBuffer, &$htmlParts) {
            if (! $inQuote) {
                return;
            }
            $inner = implode('<br>', array_map([self::class, 'parseInline'], $quoteBuffer));
            $htmlParts[] = '<blockquote class="md-blockquote">' . $inner . '</blockquote>';
            $inQuote     = false;
            $quoteBuffer = [];
        };

        $flushTable = function () use (&$inTable, &$tableBuffer, &$htmlParts) {
            if (! $inTable) {
                return;
            }
            $htmlParts[] = self::renderTable($tableBuffer);
            $inTable     = false;
            $tableBuffer = [];
        };

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // 1. Handle Fenced Code Blocks (```)
            if (str_starts_with($trimmed, '```')) {
                $flushList();
                $flushQuote();
                $flushTable();

                if (! $inCodeBlock) {
                    $inCodeBlock = true;
                    $codeLang    = trim(substr($trimmed, 3));
                    $codeBuffer  = [];
                } else {
                    $codeContent = implode("\n", $codeBuffer);
                    if (strtolower($codeLang) === 'mermaid') {
                        $htmlParts[] = '<div class="md-diagram-box">'
                            . '<div class="md-diagram-header"><i class="bi bi-diagram-3-fill"></i> Diagram Alur Proses Bisnis (Mermaid Blueprint)</div>'
                            . '<pre class="md-code md-mermaid"><code>' . htmlspecialchars($codeContent) . '</code></pre>'
                            . '</div>';
                    } else {
                        $langBadge   = $codeLang !== '' ? '<span class="md-code-lang">' . htmlspecialchars($codeLang) . '</span>' : '';
                        $htmlParts[] = '<div class="md-code-wrapper">' . $langBadge . '<pre class="md-code"><code>' . htmlspecialchars($codeContent) . '</code></pre></div>';
                    }
                    $inCodeBlock = false;
                    $codeLang    = '';
                    $codeBuffer  = [];
                }
                continue;
            }

            if ($inCodeBlock) {
                $codeBuffer[] = $line;
                continue;
            }

            // 2. Handle Markdown Tables (| ... |)
            if (str_starts_with($trimmed, '|') && str_ends_with($trimmed, '|')) {
                $flushList();
                $flushQuote();
                $inTable       = true;
                $tableBuffer[] = $trimmed;
                continue;
            } elseif ($inTable) {
                $flushTable();
            }

            // 3. Handle Blockquotes (> ...)
            if (preg_match('/^>\s?(.*)$/', $trimmed, $m)) {
                $flushList();
                $inQuote       = true;
                $quoteBuffer[] = $m[1];
                continue;
            } elseif ($inQuote) {
                $flushQuote();
            }

            // 4. Handle Lists (-, *, 1.)
            if (preg_match('/^(\s*)([-*+]|\d+\.)\s+(.*)$/', $line, $m)) {
                $marker  = $m[2];
                $content = $m[3];
                $newType = (is_numeric(rtrim($marker, '.'))) ? 'ol' : 'ul';

                if ($inList && $listType !== $newType) {
                    $flushList();
                }
                $inList       = true;
                $listType     = $newType;
                $listBuffer[] = $content;
                continue;
            } elseif ($inList && $trimmed !== '' && preg_match('/^\s{2,}(.+)$/', $line, $mCont)) {
                // Continuation of previous list item
                $lastIdx = count($listBuffer) - 1;
                if ($lastIdx >= 0) {
                    $listBuffer[$lastIdx] .= '<br>' . trim($mCont[1]);
                    continue;
                }
            } elseif ($inList) {
                $flushList();
            }

            // 5. Empty line
            if ($trimmed === '') {
                continue;
            }

            // 6. Horizontal Rule (--- or ***)
            if (preg_match('/^(---|\*\*\*|___)\s*$/', $trimmed)) {
                $htmlParts[] = '<hr class="md-hr">';
                continue;
            }

            // 7. Headings (# to ####)
            if (preg_match('/^(#{1,4})\s+(.+)$/', $trimmed, $m)) {
                $level     = strlen($m[1]);
                $rawTitle  = trim($m[2]);
                $cleanText = strip_tags(self::parseInline($rawTitle));
                $slug      = self::slugify($cleanText, $usedIds);

                if ($level >= 2 && $level <= 3) {
                    $toc[] = [
                        'level' => $level,
                        'text'  => html_entity_decode($cleanText, ENT_QUOTES, 'UTF-8'),
                        'id'    => $slug,
                    ];
                }

                $htmlParts[] = "<h{$level} id=\"{$slug}\" class=\"md-heading md-h{$level}\">"
                    . self::parseInline($rawTitle)
                    . "</h{$level}>";
                continue;
            }

            // 8. Raw safe HTML blocks in Markdown (<div, </div, <p, </p, <h1, <h3)
            if (preg_match('/^<(\/?(div|p|h1|h2|h3|h4|strong|em|br|hr))\b/i', $trimmed)) {
                $htmlParts[] = $line;
                continue;
            }

            // 9. Standard Paragraph
            $htmlParts[] = '<p class="md-p">' . self::parseInline($trimmed) . '</p>';
        }

        // Flush any remaining open blocks
        $flushList();
        $flushQuote();
        $flushTable();

        return [
            'html' => implode("\n", $htmlParts),
            'toc'  => $toc,
        ];
    }

    /**
     * Parse inline Markdown formatting (bold, italic, inline code, links, math symbols).
     */
    private static function parseInline(string $text): string
    {
        // Convert simple LaTeX math symbols used in MANUAL_BOOK_PROBIS.md
        $text = str_replace(
            ['$\ge 58$', '$\ge$', '$\le$', '$\times$', '$< 0$', '$> 0$'],
            ['&ge; 58', '&ge;', '&le;', '&times;', '&lt; 0', '&gt; 0'],
            $text
        );

        // Extract inline code spans first to protect them from further replacements
        $codeSpans = [];
        $text = (string) preg_replace_callback('/`([^`]+)`/', function ($m) use (&$codeSpans) {
            $placeholder = '%%CODE_' . count($codeSpans) . '%%';
            $codeSpans[$placeholder] = '<code class="md-inline-code">' . htmlspecialchars($m[1]) . '</code>';
            return $placeholder;
        }, $text);

        // Escape HTML except allowed safe inline tags (<br>, <strong>, <em>)
        $text = htmlspecialchars($text, ENT_NOQUOTES, 'UTF-8');
        $text = str_replace(
            ['&amp;rarr;', '&amp;ge;', '&amp;le;', '&amp;times;', '&amp;lt;', '&amp;gt;', '&amp;mdash;', '&amp;nbsp;', '&lt;br&gt;', '&lt;br/&gt;'],
            ['&rarr;', '&ge;', '&le;', '&times;', '&lt;', '&gt;', '&mdash;', '&nbsp;', '<br>', '<br>'],
            $text
        );

        // Links: [text](url)
        $text = (string) preg_replace_callback('/\[([^\]]+)\]\(([^)]+)\)/', function ($m) {
            $label = $m[1];
            $url   = $m[2];
            if (str_starts_with($url, '#')) {
                return '<a href="' . htmlspecialchars($url) . '" class="md-link">' . $label . '</a>';
            }
            return '<a href="' . htmlspecialchars($url) . '" class="md-link" target="_blank" rel="noopener">' . $label . '</a>';
        }, $text);

        // Bold: **text**
        $text = (string) preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);

        // Italic: *text*
        $text = (string) preg_replace('/(?<!\*)\*([^*\n]+)\*(?!\*)/', '<em>$1</em>', $text);

        // Restore inline code spans
        if (! empty($codeSpans)) {
            $text = strtr($text, $codeSpans);
        }

        return $text;
    }

    /**
     * Render Markdown table rows into a styled HTML table.
     *
     * @param array<int, string> $rows
     */
    private static function renderTable(array $rows): string
    {
        if (count($rows) < 2) {
            return '';
        }

        $parseRow = function (string $row): array {
            $trimmed = trim($row, '| ');
            $cells   = explode('|', $trimmed);
            return array_map('trim', $cells);
        };

        $headers = $parseRow($rows[0]);
        $aligns  = [];

        // Check separator line (row 1)
        $startBodyIdx = 1;
        if (isset($rows[1]) && preg_match('/^[\|\s:\-]+$/', $rows[1])) {
            $sepCells     = $parseRow($rows[1]);
            $startBodyIdx = 2;
            foreach ($sepCells as $idx => $sep) {
                if (str_starts_with($sep, ':') && str_ends_with($sep, ':')) {
                    $aligns[$idx] = 'center';
                } elseif (str_ends_with($sep, ':')) {
                    $aligns[$idx] = 'right';
                } else {
                    $aligns[$idx] = 'left';
                }
            }
        }

        $thead = '<thead><tr>';
        foreach ($headers as $idx => $h) {
            $align  = $aligns[$idx] ?? 'left';
            $thead .= "<th style=\"text-align:{$align};\">{self_inline}</th>";
            $thead  = str_replace('{self_inline}', self::parseInline($h), $thead);
        }
        $thead .= '</tr></thead>';

        $tbody = '<tbody>';
        for ($i = $startBodyIdx, $n = count($rows); $i < $n; $i++) {
            $cells  = $parseRow($rows[$i]);
            $tbody .= '<tr>';
            foreach ($headers as $idx => $_) {
                $val    = $cells[$idx] ?? '';
                $align  = $aligns[$idx] ?? 'left';
                $tbody .= "<td style=\"text-align:{$align};\">" . self::parseInline($val) . '</td>';
            }
            $tbody .= '</tr>';
        }
        $tbody .= '</tbody>';

        return '<div class="table-responsive md-table-wrap"><table class="table md-table">' . $thead . $tbody . '</table></div>';
    }

    /**
     * Generate unique URL-friendly anchor slug.
     *
     * @param string $text
     * @param array<string, int> $usedIds
     */
    private static function slugify(string $text, array &$usedIds): string
    {
        $slug = strtolower(trim($text));
        $slug = (string) preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        if ($slug === '') {
            $slug = 'section';
        }
        $slug = 'doc-' . $slug;

        if (isset($usedIds[$slug])) {
            $usedIds[$slug]++;
            return $slug . '-' . $usedIds[$slug];
        }

        $usedIds[$slug] = 1;
        return $slug;
    }
}

