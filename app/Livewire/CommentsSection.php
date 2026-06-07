<?php

namespace App\Livewire;

use App\Models\News;
use App\Models\Comment;
use Livewire\Component;

class CommentsSection extends Component
{
    public News $news;

    public string $body = '';

    public $comments;

    protected $rules = [
        'body' => 'required|string|min:2|max:1000',
    ];

    protected $messages = [
        'body.required' => 'Please write a comment first.',
        'body.min' => 'The comment is too short.',
        'body.max' => 'The comment is too long.',
    ];

    public function mount(News $news): void
    {
        $this->news = $news;
        $this->loadComments();
    }

    public function loadComments(): void
    {
        $this->comments = $this->news->comments()
            ->with(['user.profile', 'likes'])
            ->latest()
            ->get();
    }

    public function addComment(): void
    {
        $this->validate();

        Comment::create([
            'user_id' => auth()->id(),
            'commentable_id' => $this->news->id,
            'commentable_type' => News::class,
            'body' => trim($this->body),
        ]);

        $this->body = '';
        $this->loadComments();
    }

    public function deleteComment(int $commentId): void
    {
        $comment = Comment::query()->findOrFail($commentId);

        if ($comment->user_id !== auth()->id() && ! auth()->user()?->hasRole('super_admin')) {
            return;
        }

        $comment->delete();

        $this->loadComments();
    }

    public function render()
    {
        return view('livewire.comments-section');
    }
}