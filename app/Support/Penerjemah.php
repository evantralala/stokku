<?php

namespace App\Support;

use Illuminate\Translation\Translator;

class Penerjemah extends Translator
{
    protected function makeReplacements($line, array $replace)
    {
        $line = preg_replace_callback('/\[\[(\w+)\|([^|\]]*)\|([^\]]*)\]\]/u', function (array $m) use ($replace) {
            $nilai = trim(strip_tags((string) ($replace[$m[1]] ?? '')));

            return $nilai === '1' ? $m[2] : $m[3];
        }, $line);

        return parent::makeReplacements($line, $replace);
    }
}
