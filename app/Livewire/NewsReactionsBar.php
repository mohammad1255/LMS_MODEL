<?php

namespace App\Livewire;

use App\Models\News;
use App\Models\NewsReaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NewsReactionsBar extends Component
{
    public News $news;

    public ?string $selectedReaction = null;

    public array $reactionTypes = [
        'like' => ['emoji' => '👍', 'label' => 'Like'],
        'love' => ['emoji' => '❤️', 'label' => 'Love'],
        'celebrate' => ['emoji' => '🎉', 'label' => 'Celebrate'],
        'wow' => ['emoji' => '😮', 'label' => 'Wow'],
        'thanks' => ['emoji' => '🙏', 'label' => 'Thanks'],
    ];

    public function mount(News $news): void
    {
        $this->news = $news;
        $this->selectedReaction = $this->news->userReaction(Auth::user());
    }

    public function react(string $type): void
    {
        if (! Auth::check()) {
            return;
        }

        if (! array_key_exists($type, $this->reactionTypes)) {
            return;
        }

        $existingReaction = NewsReaction::query()
            ->where('news_id', $this->news->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingReaction && $existingReaction->reaction_type === $type) {
            $existingReaction->delete();
            $this->selectedReaction = null;
        } else {
            NewsReaction::query()->updateOrCreate(
                [
                    'news_id' => $this->news->id,
                    'user_id' => Auth::id(),
                ],
                [
                    'reaction_type' => $type,
                ]
            );

            $this->selectedReaction = $type;
        }

        $this->news->refresh();
    }

    public function render()
    {
        $counts = NewsReaction::query()
            ->where('news_id', $this->news->id)
            ->selectRaw('reaction_type, COUNT(*) as total')
            ->groupBy('reaction_type')
            ->pluck('total', 'reaction_type')
            ->toArray();

        $total = array_sum($counts);

        return view('livewire.news-reactions-bar', [
            'counts' => $counts,
            'total' => $total,
            'reactionTypes' => $this->reactionTypes,
            'selectedReaction' => $this->selectedReaction,
        ]);
    }
}