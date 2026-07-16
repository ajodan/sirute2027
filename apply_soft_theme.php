<?php

$files = [
    __DIR__ . '/resources/views/layouts/sidebar.blade.php',
    __DIR__ . '/resources/views/layouts/navigation.blade.php',
    __DIR__ . '/resources/views/dashboard.blade.php'
];

$replacements = [
    // Backgrounds
    'bg-hacker-900' => 'bg-soft-800',
    'bg-hacker-800' => 'bg-soft-700',
    'bg-black' => 'bg-soft-900',
    
    // Borders
    'border-hacker-green/30' => 'border-soft-700',
    'border-hacker-green/50' => 'border-soft-700',
    'border-hacker-green' => 'border-soft-700',
    'border-b border-soft-700' => 'border-b border-soft-700', // normalize

    // Texts
    'text-hacker-green/80' => 'text-soft-text',
    'text-hacker-green/70' => 'text-soft-text',
    'text-hacker-green/60' => 'text-slate-400',
    'text-hacker-green/50' => 'text-slate-400',
    'text-hacker-green' => 'text-white',
    'text-hacker-lightgreen' => 'text-soft-text',
    
    // Hover Effects
    'hover:bg-hacker-800' => 'hover:bg-soft-primary hover:text-white',
    'hover:text-hacker-green' => 'hover:text-white',
    'hover:bg-hacker-900' => 'hover:bg-soft-700',
    'hover:shadow-neon' => 'hover:shadow-glow',
    'shadow-neon-strong' => 'shadow-soft',
    'shadow-neon' => 'shadow-soft',
    
    // Buttons
    'bg-hacker-darkgreen' => 'bg-soft-primary',
    'hover:bg-hacker-green' => 'hover:bg-soft-primaryHover',
    'hover:text-black' => 'hover:text-white',
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        foreach ($replacements as $search => $replace) {
            $content = str_replace($search, $replace, $content);
        }
        file_put_contents($file, $content);
        echo "Updated: $file\n";
    } else {
        echo "Not found: $file\n";
    }
}
