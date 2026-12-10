<?php

namespace App\Support;

class Html
{
    private const TAGS = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li', 'table', 'thead',
        'tbody', 'tfoot', 'tr', 'th', 'td', 'h2', 'h3', 'h4', 'blockquote', 'hr', 'span', 'div'];
    private const HAPUS = ['script', 'style', 'iframe', 'object', 'embed', 'link', 'meta', 'form', 'input', 'button', 'svg', 'math'];

    /** Bersihkan HTML. Teks polos lama (tanpa tag) diubah jadi HTML dengan <br>. */
    public static function bersih(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }
        if ($html === strip_tags($html)) {
            return nl2br(e($html));
        }

        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $doc->getElementsByTagName('div')->item(0);
        self::telusuri($root);
        self::ukuranTabel($root);

        $out = '';
        foreach ($root->childNodes as $n) {
            $out .= $doc->saveHTML($n);
        }
        return trim($out);
    }

    /**
     * Agar tinggi baris dihormati PDF, nilainya dipasang juga ke tiap sel.
     */
    private static function ukuranTabel(\DOMElement $root): void
    {
        foreach (iterator_to_array($root->getElementsByTagName('tr')) as $tr) {
            if (!preg_match('/height:\s*(\d+)px/', $tr->getAttribute('style'), $m)) {
                continue;
            }
            foreach ($tr->childNodes as $sel) {
                if ($sel instanceof \DOMElement && in_array($sel->nodeName, ['td', 'th'], true)) {
                    $sel->setAttribute('style', trim($sel->getAttribute('style') . '; height: ' . $m[1] . 'px', '; '));
                }
            }
        }
    }

    private static function telusuri(\DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $c) {
            if ($c instanceof \DOMComment) {
                $node->removeChild($c);
                continue;
            }
            if (!$c instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($c->nodeName);
            if (in_array($tag, self::HAPUS, true)) {
                $node->removeChild($c);
                continue;
            }

            self::telusuri($c);

            if (!in_array($tag, self::TAGS, true)) {
                while ($c->firstChild) {
                    $node->insertBefore($c->firstChild, $c);
                }
                $node->removeChild($c);
                continue;
            }

            self::bersihkanAtribut($c, $tag);
        }
    }

    /** Hanya atribut aman yang dipertahankan; ukuran tabel (px) diterima dengan batas wajar. */
    private static function bersihkanAtribut(\DOMElement $c, string $tag): void
    {
        $style = [];
        $simpan = [];
        $px = fn (string $v, int $min, int $max) => ctype_digit($v) ? max($min, min($max, (int) $v)) : null;

        foreach (iterator_to_array($c->attributes) as $a) {
            $nm = strtolower($a->nodeName);
            $val = $a->nodeValue;

            if (in_array($nm, ['colspan', 'rowspan'], true) && ctype_digit($val)) {
                continue;
            }
            if ($nm === 'colwidth' && in_array($tag, ['td', 'th'], true)) {       // dari editor: "120" atau "120,80"
                $w = array_sum(array_map('intval', explode(',', $val)));
                if ($w >= 30 && preg_match('/^\d+(,\d+)*$/', $val)) {
                    $style['width'] = max(10, min($w, 900) - 15) . 'px';   // di editor lebar sudah termasuk padding; PDF menambahkannya (15px)
                    $simpan['colwidth'] = $val;   // editor membaca atribut ini saat draft dibuka lagi
                }
            } elseif ($nm === 'style') {
                if (preg_match('/text-align:\s*(left|center|right|justify)/i', $val, $m)) {
                    $style['text-align'] = strtolower($m[1]);
                }
                if ($tag === 'tr' && preg_match('/(?<![-\w])height:\s*(\d+)px/i', $val, $m) && ($h = $px($m[1], 10, 600))) {
                    $style['height'] = $h . 'px';
                }
                if ($tag === 'table' && preg_match('/(?<![-\w])width:\s*(\d+)px/i', $val, $m) && ($w = $px($m[1], 30, 900))) {
                    $style['width'] = $w . 'px';
                }
            }
            $c->removeAttribute($a->nodeName);
        }

        foreach ($simpan as $k => $v) {
            $c->setAttribute($k, $v);
        }
        if ($style) {
            $c->setAttribute('style', implode('; ', array_map(fn ($k, $v) => "$k: $v", array_keys($style), $style)));
        }
    }
}
