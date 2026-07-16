<?php
$modelsDir = __DIR__ . '/app/Models';
$files = scandir($modelsDir);

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        $path = $modelsDir . '/' . $file;
        $content = file_get_contents($path);
        if (strpos($content, '$guarded') === false && strpos($content, 'class ') !== false) {
            $content = preg_replace('/\{/', "{\n    protected \$guarded = [];\n", $content, 1);
            file_put_contents($path, $content);
        }
    }
}
echo "Models updated with \$guarded = []";
