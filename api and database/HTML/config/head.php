<?php
// Each view supplies its own metadata and stylesheet references.
echo '<!doctype html>' . "\n" . $htmlTag . "\n<head>\n";
require __DIR__ . '/heads/' . $pageName . '.html';
echo "</head>\n<body>\n";
