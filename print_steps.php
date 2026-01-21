<?php
$files = glob(__DIR__ . '/steps/*.md');
natsort($files);

$output = '';

foreach ($files as $file) {
    $filename = basename($file);
    $content = file_get_contents($file);
    
    $output .= "## $filename\n\n";
    $output .= $content . "\n\n";
}

file_put_contents(__DIR__ . '/steps.md', $output);

echo "steps.md berhasil dibuat!\n";
echo "Total files: " . count($files) . "\n";
