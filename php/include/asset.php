<?php
// Browsers keep CSS and JS for days without checking; a new address per version avoids mixing old and new files.
function asset($path)
{
    return $path . '?v=' . filemtime(__DIR__ . '/../' . $path);
}
