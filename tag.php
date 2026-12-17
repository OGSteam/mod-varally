<?php

function check_tag(&$tag)
{
    if (str_starts_with($tag, ';')) $tag = substr($tag, 1);
    if (str_ends_with($tag, ';')) $tag = substr($tag, 0, -1);
}
