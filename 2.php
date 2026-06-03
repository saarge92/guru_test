<?php

class CommentLimiter
{
    /** @var array<int, array<int>> */
    private array $userHistories = [];

    private const PERIOD_SECONDS_LIMIT = 10;
    private const MAX_COMMENTS = 3;

    public function canPost(int $userId): bool 
    {
        $now = microtime(true);

        if (!isset($this->userHistories[$userId])) {
            $this->userHistories[$userId] = [];
        }

        $this->userHistories[$userId][] = $now;

        $this->userHistories[$userId] = array_filter(
            $this->userHistories[$userId],
             static fn (float $element) => $element >= $now - self::PERIOD_SECONDS_LIMIT
        );

        if (count($this->userHistories[$userId]) <= self::MAX_COMMENTS) {
            return true;
        }

        return false;
    }
}

$limiter = new CommentLimiter();
$userId = 42;

var_dump($limiter->canPost($userId));
var_dump($limiter->canPost($userId));
var_dump($limiter->canPost($userId));

var_dump($limiter->canPost($userId)); 

echo "Ждем 11 секунд...\n";
sleep(11);

var_dump($limiter->canPost($userId));