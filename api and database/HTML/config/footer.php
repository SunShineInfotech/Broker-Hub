<?php
if ($showFooter) {
    require __DIR__ . '/footer-' . $footerKind . '.html';
}
if ($pageEnd !== '') {
    require __DIR__ . '/ends/' . $pageEnd . '.html';
}
echo "</body>\n</html>\n";
