<x-layouts.app>
  <div class="max-w7xl mx-auto px-6">
    <h2 class="font-semibold text-xl leading-tight">フォーム</h2>
    @if(session('message'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
        <span class="block sm:inline">{{ session('message') }}</span>
      </div>
    @endif
    <form method="POST" action="{{ route('post.store') }}">
      @csrf
      <div class="mt-8">
        <div class="w-full flex flex-col">
          <label class="mb-2 font-bold text-lg" for="title">件名</label>
          <x-input-error :messages="$errors->get('title')" class="mb-4" />
          <input class="border p-3 rounded-lg mb-4" type="text" name="title" id="title" value="{{ old('title') }}" />  
        </div>
        <div class="w-full flex flex-col">
          <label class="mb-2 font-bold text-lg" for="body">本文</label>
          <x-input-error :messages="$errors->get('body')" class="mb-4" />
          <textarea class="border p-3 rounded-lg mb-4" name="body" id="body" rows="5">{{ old('body') }}</textarea>
        </div>
        <flux:button type="submit" variant="primary" class="w-full cursor-pointer transition-opacity duration-300 hover:opacity-70">送信する</flux:button>
      </div>
    </form>
  </div>
</x-layouts.app>