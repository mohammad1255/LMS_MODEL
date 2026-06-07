<?php

namespace App\Observers;

use App\Models\NewsReaction;
use App\Support\Notify;

class NewsReactionObserver
{
    public function created(NewsReaction $reaction): void
    {
        $this->sendReactionNotification($reaction);
    }

    public function updated(NewsReaction $reaction): void
    {
        if ($reaction->wasChanged('reaction_type')) {
            $this->sendReactionNotification($reaction);
        }
    }

    private function sendReactionNotification(NewsReaction $reaction): void
    {
        $reaction->loadMissing(['user', 'news.user']);

        $by = $reaction->user;
        $news = $reaction->news;
        $owner = $news?->user;

        if (! $by || ! $news || ! $owner) {
            return;
        }

        // لا ترسل إشعار إذا صاحب الخبر تفاعل مع خبره
        if ($owner->is($by)) {
            return;
        }

        Notify::newsReaction(
            reactionType: $reaction->reaction_type,
            byName: $by->name,
            owner: $owner,
            news: $news
        );
    }
}