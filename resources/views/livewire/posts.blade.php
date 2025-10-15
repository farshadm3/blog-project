<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8 gap-4">
        <h1 class="text-3xl font-bold tracking-tight">Blog</h1>
        <div class="flex items-center gap-3 ml-auto">
            <div class="relative">
                <input type="text" wire:model.debounce.400ms="search" placeholder="Search posts..." class="w-64 rounded-xl border-zinc-300 dark:border-zinc-700 bg-white/70 dark:bg-zinc-900/70 pr-9 focus:ring-2 focus:ring-indigo-500" />
                <svg class="absolute right-3 top-2.5 h-5 w-5 text-zinc-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/></svg>
            </div>
            @auth
            <button wire:click="toggleForm" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-white shadow hover:bg-indigo-500 active:bg-indigo-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-current"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2z"/></svg>
            New Post
        </button>
            @endauth
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-xl bg-emerald-600/10 text-emerald-700 dark:text-emerald-300 px-4 py-3">
            {{ session('status') }}
        </div>
    @endif

    @auth
    <div @class(['mb-10'=>true,'hidden'=>!$showForm && !$postId])>
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-4">
                    <div>
                        <input type="text" wire:model.defer="title" placeholder="Title" class="w-full rounded-xl text-white border-zinc-300 dark:border-zinc-700 bg-transparent focus:ring-2 focus:ring-indigo-500" />
                        @error('title') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <input type="datetime-local" wire:model.defer="published_at" class="w-full rounded-xl text-white border-zinc-300 dark:border-zinc-700 bg-transparent focus:ring-2 focus:ring-indigo-500" />
                        @error('published_at') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <input type="file" wire:model="image" class="w-full rounded-xl border-white text-white dark:border-zinc-700 bg-transparent focus:ring-2 focus:ring-indigo-500" />
                        @error('image') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div>
                    <textarea rows="6" wire:model.defer="content" placeholder="Write your post..."  class="w-full rounded-xl text-white border-zinc-300 dark:border-zinc-700 bg-transparent focus:ring-2 focus:ring-indigo-500"></textarea>
                    @error('content') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mt-4 flex items-center gap-3">
                <button wire:click="{{ $postId ? 'update' : 'create' }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500">{{ $postId ? 'Update' : 'Publish' }}</button>
                <button wire:click="cancelEdit" class="rounded-xl bg-zinc-200 dark:bg-zinc-800 px-4 py-2 text-white">Cancel</button>
            </div>
        </div>
    </div>
    @endauth

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($posts as $post)
            <div class="group rounded-2xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm hover:shadow-md transition">
                @if ($post->image_path)
                    <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" class="h-44 w-full object-cover" />
                @else
                    <div class="h-44 w-full bg-gradient-to-br from-indigo-500/10 to-fuchsia-500/10"></div>
                @endif
                <div class="p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-semibold line-clamp-1 text-white">{{ $post->title }}</h2>
                        <span class="text-xs text-zinc-500">{{ optional($post->published_at)->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400 line-clamp-3">{{ $post->content }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        <div class="text-xs text-zinc-500">by {{ $post->user->name ?? 'Unknown' }}</div>
                        @auth
                        @if (auth()->id() === $post->user_id)
                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition">
                            <button wire:click="edit({{ $post->id }})" class="rounded-lg bg-zinc-200 dark:bg-zinc-800 px-3 py-1 text-xs text-white">Edit</button>
                            <button wire:click="delete({{ $post->id }})" class="rounded-lg bg-rose-600 px-3 py-1 text-xs text-white">Delete</button>
                        </div>
                        @endif
                        @endauth
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $posts->links() }}
    </div>
</div>
