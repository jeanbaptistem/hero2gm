<?php
// Overwrites the CSS and JS files with their minified version: for the Heroku build only.
// Licence comments, which start with /*!, are kept.
require __DIR__ . '/../vendor/autoload.php';

use MatthiasMullie\Minify;

foreach (glob(__DIR__ . '/../php/css/*.css') as $file) {
    (new Minify\CSS($file))->minify($file);
}
foreach (glob(__DIR__ . '/../php/js/*.js') as $file) {
    (new Minify\JS($file))->minify($file);
}
