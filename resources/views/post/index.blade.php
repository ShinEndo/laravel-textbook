<x-layouts.app>
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="font-semibold text-xl leading-tight">一覧表示</h2>
    <x-message :message="session('message')" />
    <div class="mx-auto px-6">
      @foreach ($posts as $post)
        <div class="mt-6 p-6 bg-white rounded-2xl shadow-md border border-gray-200">
          <p class="p-4 text-lg font-semibold text-black">
            件名：<a href="{{ route('post.show', $post) }}" class="text-blue-600 hover:underline">{{ $post->title }}</a>
          </p>
          <hr class="w-full">
          <p class="mt-4 p-4 text-black">{{ $post->body }}</p>
          <div class="flex justify-end p-4 text-sm font-semibold">
            <p class="text-black">{{ $post->created_at }} / {{ $post->user->name?? '匿名' }}</p>
          </div>
        </div>
      @endforeach
      <div class="my-4">
        {{ $posts->links() }}
      </div>
    </div>
  </div>
</x-layouts.app>