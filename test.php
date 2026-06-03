<?php

function validatePost(string $post): bool {
    $stack = [];
    $pattern = '/<([^>]+)>/';
    $matches = [];

    preg_match_all($pattern, $post, $matches);

    $selectedTags = $matches[1] ?? [];

    foreach($selectedTags as $selectedTag) {
        $content = trim($selectedTag);

        if (str_starts_with($content, '/')) {
            $currentTag = substr($content, 1);
            $currentTag = strtolower(trim($currentTag));

            $lastTagName = array_shift($stack);

            if ($lastTagName !== $currentTag) {
                return false;
            }

            continue;
        }

        $parts = explode(' ', $content, 2);
        array_unshift($stack, strtolower($parts[0]));
    }

    if (!empty($stack)) {
        return false;
    }

    if (substr_count($post, '<') !== substr_count($post, '>')) {
        return false;
    }

    return true;
}

$postTag = '<a href="" title=""> </a>
<code> </code>
<i> </i>
<strike> </strike>
<strong> </strong>
';

echo (validatePost($postTag) === true ? "true" : "false") . "\n" . PHP_EOL;

$wrongPost = '<a><p>Привет Мир </a>';

echo (validatePost($wrongPost) === true ? "true" : "false") . "\n" . PHP_EOL;
