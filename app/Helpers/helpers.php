<?php

function active($path)
{
    $path2 = explode('/', request()->path());

    return request()->is($path) ? 'active' : '';
}
