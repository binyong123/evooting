<?php
function esc($str)
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function url($path = '')
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}
