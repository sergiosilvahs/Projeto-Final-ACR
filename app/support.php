<?php

function imagem_url(?string $url): string
{
    if (! $url) {
        return asset('images/placeholder.svg');
    }

    if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
        return $url;
    }

    if (str_starts_with($url, 'images/')) {
        return asset($url);
    }

    return asset('storage/'.$url);
}
