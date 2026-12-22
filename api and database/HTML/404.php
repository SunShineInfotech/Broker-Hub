<?php
$pageName = '404';
$htmlTag = '<html lang="en">';
$headerKind = 'standard';
$footerKind = 'standard';
$showFooter = true;
$pageEnd = 'e75d77836313';
require __DIR__ . '/config/head.php';
require __DIR__ . '/config/header.php';
?>
<main id="main"> <section class="error-page" data-animate="fade-up" data-animate-stagger="0.12"> <p class="error-code" aria-hidden="true">404</p> <h1>This page has moved out</h1> <p>We could not find the page you were looking for. Try a search or head back home.</p> <form class="search-bar w-100" style="max-width: 480px" role="search" onsubmit="return false"><svg class="icon" aria-hidden="true"><use href="#i-search"></use></svg><input type="search" placeholder="Search properties" aria-label="Search properties"><button type="submit" class="btn btn-primary">Search</button></form> <div class="mt-4 d-flex flex-wrap gap-2 justify-content-center"><a class="btn btn-outline-primary" href="index-2.php"><svg class="icon" aria-hidden="true"><use href="#i-home"></use></svg> Home</a><a class="btn btn-outline-primary" href="listing.php">Properties</a><a class="btn btn-outline-primary" href="contact.php">Contact</a></div> </section> </main>
<?php require __DIR__ . '/config/footer.php'; ?>
