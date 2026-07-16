<?php

$file = __DIR__ . '/resources/views/layouts/sidebar.blade.php';
$content = file_get_contents($file);

// Replace the dashboard hardcoded active state first
$content = str_replace(
    '<a href="{{ route(\'dashboard\') }}" class="flex items-center bg-indigo-50 text-indigo-700 text-sm font-medium rounded-lg px-4 py-2.5">',
    '<a href="{{ route(\'dashboard\') }}" class="flex items-center {{ request()->routeIs(\'dashboard\') ? \'bg-soft-primary text-white shadow-soft\' : \'text-soft-text hover:bg-soft-700 hover:text-white hover:shadow-glow\' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-2">',
    $content
);

// Match all other links
$pattern = '/<a href="\{\{ route\(\'([^\']+)\'\) \}\}" class="flex items-center text-soft-text hover:bg-soft-700 hover:text-white hover:shadow-glow transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-2">/';

$content = preg_replace_callback($pattern, function($matches) {
    $routeName = $matches[1];
    
    // For specific routes, we might want a wildcard match (e.g., admin.warga.*)
    $routePattern = $routeName;
    if (str_ends_with($routeName, '.index')) {
        $routePattern = str_replace('.index', '.*', $routeName);
    }

    return '<a href="{{ route(\'' . $routeName . '\') }}" class="flex items-center {{ request()->routeIs(\'' . $routePattern . '\') ? \'bg-soft-primary text-white shadow-soft\' : \'text-soft-text hover:bg-soft-700 hover:text-white hover:shadow-glow\' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-2">';
}, $content);

file_put_contents($file, $content);
echo "Sidebar active states updated successfully!\n";
