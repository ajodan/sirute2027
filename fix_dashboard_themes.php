<?php

$files = [
    __DIR__ . '/resources/views/admin/dashboard.blade.php',
    __DIR__ . '/resources/views/warga/dashboard.blade.php',
];

$replacements = [
    'text-gray-800' => 'text-white',
    'text-gray-900' => 'text-white',
    'text-gray-600' => 'text-slate-400',
    'text-gray-500' => 'text-slate-400',
    'border-gray-100' => 'border-soft-700',
    'border-gray-200' => 'border-soft-700',
    'bg-gray-50' => 'bg-soft-700',
    'bg-white' => 'bg-soft-800',
    'shadow-sm' => 'shadow-soft hover:shadow-glow transition-all duration-300',
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    
    $content = file_get_contents($file);
    foreach ($replacements as $search => $replace) {
        $content = str_replace($search, $replace, $content);
    }
    file_put_contents($file, $content);
    echo "Updated $file\n";
}
