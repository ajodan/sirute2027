<?php

$files = [
    __DIR__ . '/resources/views/layouts/sidebar.blade.php',
    __DIR__ . '/resources/views/layouts/navigation.blade.php',
    __DIR__ . '/resources/views/dashboard.blade.php'
];

$replacements = [
    // Sidebar & Navigation backgrounds
    'bg-white' => 'bg-hacker-900',
    'bg-gray-50' => 'bg-hacker-900',
    'border-gray-100' => 'border-hacker-green/30',
    'border-gray-200' => 'border-hacker-green/30',
    'border-gray-300' => 'border-hacker-green/50',
    
    // Text colors
    'text-gray-900' => 'text-hacker-green',
    'text-gray-800' => 'text-hacker-green',
    'text-gray-700' => 'text-hacker-green/80',
    'text-gray-600' => 'text-hacker-green/70',
    'text-gray-500' => 'text-hacker-green/60',
    'text-gray-400' => 'text-hacker-green/50',
    
    // Hover effects
    'hover:bg-indigo-50' => 'hover:bg-hacker-800',
    'hover:text-indigo-700' => 'hover:text-hacker-green hover:shadow-neon transition-all duration-300',
    'hover:text-gray-900' => 'hover:text-hacker-green hover:shadow-neon',
    'hover:text-gray-700' => 'hover:text-hacker-green',
    'hover:bg-gray-100' => 'hover:bg-hacker-800',
    
    // Specific buttons/accents
    'bg-indigo-600' => 'bg-hacker-darkgreen border border-hacker-green',
    'hover:bg-indigo-700' => 'hover:bg-hacker-green hover:text-black hover:shadow-neon',
    'text-indigo-600' => 'text-hacker-green font-bold',
    
    // Shadow
    'shadow-sm' => 'shadow-neon',
    'shadow-md' => 'shadow-neon-strong',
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
