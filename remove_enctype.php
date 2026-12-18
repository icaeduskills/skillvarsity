<?php
$dir = new RecursiveDirectoryIterator('c:\xampp\htdocs\skillvarsity-new\resources\views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

$count = 0;
foreach($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    $original_content = $content;

    // Use a regex with preg_replace_callback. 
    // To handle forms that might have </form> matching, we use lazy .*?
    $content = preg_replace_callback('/(<form\b[^>]*>)(.*?)(<\/form>)/is', function($matches) {
        $start_tag = $matches[1];
        $inner_html = $matches[2];
        $end_tag = $matches[3];

        if (stripos($inner_html, 'type="file"') === false && stripos($inner_html, "type='file'") === false && stripos($start_tag, 'type="file"') === false) {
            $start_tag = preg_replace('/\s*enctype=[\'"]multipart\/form-data[\'"]/i', '', $start_tag);
        }

        return $start_tag . $inner_html . $end_tag;
    }, $content);

    // If there is still an enctype="multipart/form-data" left, it means
    // it was not enclosed in <form>...</form> properly, or type="file" existed.
    if ($content !== $original_content) {
        file_put_contents($path, $content);
        echo "Updated: " . basename($path) . "\n";
        $count++;
    } 

    if (stripos($content, 'enctype="multipart/form-data"') !== false) {
        echo "Still has enctype: " . basename($path) . "\n";
    }
}
echo "Total updated files: $count\n";
