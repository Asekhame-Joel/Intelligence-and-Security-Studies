<?php

if (! function_exists('navlink')) {
    /**
     * Build the href, class and active-state attributes for a navigation link.
     * The link points to the first route given and is marked active when the
     * current route matches any of them (e.g. Faculty sits under Student Life).
     */
    function navlink(string|array $routes, string $class = '', ?string $url = null): string
    {
        $routes = (array) $routes;
        $route = $routes[0];
        $active = request()->routeIs(...$routes);
        $classes = trim($class.($active ? ' active' : ''));

        $attrs = [];
        if ($active) {
            $attrs[] = 'aria-current="page"';
        }
        if ($classes !== '') {
            $attrs[] = 'class="'.e($classes).'"';
        }
        if ($active) {
            $attrs[] = 'data-status="active"';
        }
        $attrs[] = 'href="'.e($url ?? route($route)).'"';

        return implode(' ', $attrs);
    }
}
