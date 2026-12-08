<?php
add_filter('render_block', function($html){ return preg_replace('#href="/(?!/|scope:)#', 'href="'.home_url('/'), $html); }, 99);
