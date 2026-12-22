<?php
// Preserve the navigation state and layout from each original page.
$header = file_get_contents(__DIR__ . '/header-' . $headerKind . '.html');
$variants = json_decode(file_get_contents(__DIR__ . '/header-variants.json'), true);
foreach (array_reverse($variants[$pageName] ?? []) as [$offset, $length, $replacement]) {
    $header = substr_replace($header, $replacement, $offset, $length);
}
echo $header;
