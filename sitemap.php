<?php
header("Content-Type: application/xml; charset=utf-8");

$baseUrl = "https://raptormobileapps.com";

// Store visited URLs
$visited = [];

// Crawl function
function crawl($url, &$visited, $baseUrl) {

    // Normalize URL (remove trailing slash)
    $url = rtrim($url, '/');

    if (in_array($url, $visited)) return;

    $visited[] = $url;

    $html = @file_get_contents($url);
    if (!$html) return;

    // Extract all links
    preg_match_all('/href="([^"]+)"/i', $html, $matches);

    foreach ($matches[1] as $link) {

        // Skip invalid links
        if (
            strpos($link, '#') !== false ||
            strpos($link, 'javascript:') !== false ||
            strpos($link, 'mailto:') !== false
        ) continue;

        // Convert relative to absolute
        if (strpos($link, 'http') !== 0) {
            $link = $baseUrl . '/' . ltrim($link, '/');
        }

        // Only crawl internal links
        if (strpos($link, $baseUrl) === 0) {
            crawl($link, $visited, $baseUrl);
        }
    }
}

// Start crawling from homepage
crawl($baseUrl, $visited, $baseUrl);

// Generate XML
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

<?php foreach ($visited as $url): ?>

    <url>
        <loc><?php echo htmlspecialchars($url); ?></loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority><?php echo ($url == $baseUrl) ? "1.0" : "0.7"; ?></priority>
    </url>

<?php endforeach; ?>

</urlset>