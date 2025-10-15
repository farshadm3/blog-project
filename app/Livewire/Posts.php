<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;

class Posts extends Component
{
    use WithFileUploads, WithPagination;

    public $title = '';
    public $content = '';
    public $image = null;
    public $published_at = '';
    public $postId = null;
    public $showForm = false;
    public $search = '';
    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function toggleForm(): void
    {
        $this->showForm = !$this->showForm;
    }

    public function create()
    {
        if (!Auth::check()) return redirect()->route('login');
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('images/posts', 'public');
        }

        Post::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'content' => $this->content,
            'image_path' => $imagePath,
            'published_at' => $this->published_at ?: now(),
        ]);

        $this->reset(['title','content','image','published_at','postId']);
        session()->flash('status', 'Post created');
    }

    public function edit(int $id)
    {
        $post = Post::findOrFail($id);
        if (!Auth::check() || Auth::id() !== $post->user_id) abort(403);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
        $this->published_at = optional($post->published_at)->format('Y-m-d\TH:i');
        $this->showForm = true;
    }

    public function update()
    {
        if (!$this->postId) return;
        $post = Post::findOrFail($this->postId);
        if (!Auth::check() || Auth::id() !== $post->user_id) abort(403);

        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $imagePath = $post->image_path;
        if ($this->image) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $this->image->store('images/posts', 'public');
        }

        $post->update([
            'title' => $this->title,
            'content' => $this->content,
            'image_path' => $imagePath,
            'published_at' => $this->published_at ?: $post->published_at,
        ]);

        $this->reset(['title','content','image','published_at','postId']);
        $this->showForm = false;
        session()->flash('status', 'Post updated');
    }

    public function delete(int $id)
    {
        $post = Post::findOrFail($id);
        if (!Auth::check() || Auth::id() !== $post->user_id) abort(403);
        if ($post->image_path) Storage::disk('public')->delete($post->image_path);
        $post->delete();
        session()->flash('status', 'Post deleted');
    }

    public function cancelEdit()
    {
        $this->reset(['title','content','image','published_at','postId']);
    }

    public function render()
    {
        $posts = Post::query()
            ->when($this->search, function ($q) {
                $term = '%'.$this->search.'%';
                $q->where(function ($qq) use ($term) {
                    $qq->where('title', 'like', $term)
                       ->orWhere('content', 'like', $term);
                });
            })
            ->latest('published_at')
            ->latest()
            ->with('user')
            ->paginate(9);
        return view('livewire.posts', [ 'posts' => $posts ])->layout('layouts.app');
    }
}
