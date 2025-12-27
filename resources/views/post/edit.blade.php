<x-layouts.app>
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="font-semibold text-xl leading-tight">個別表示</h2>
      @if(session('message'))
      <div class="text-red-600 font-bold">
        {{ session('message') }}
      </div>
      @endif
      <form method="POST" action="{{ route('post.update', $post) }}">
        @csrf
        @method('PATCH')
        <div class="mt-8">
          <div class="w-full flex flex-col">
            <label for="title" class="font-semibold mt-4">タイトル</label>
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" class="mt-2 p-2 border rounded w-full" value="{{ old('title', $post->title) }}">
          </div>
          <div class="w-full flex flex-col">
            <label for="body" class="font-semibold mt-4">本文</label>
            <x-input-error :messages="$errors->get('body')" class="mt-2" />
            <textarea name="body" id="body" class="mt-2 p-2 border rounded w-full">{{ old('body', $post->body) }}</textarea>
          </div>
          <flux:button variant="primary" type="submit" class="w-full mt-4 cursor-pointer">送信する</flux:button>
        </div>
      </form>
    </div>
</x-layouts.app>