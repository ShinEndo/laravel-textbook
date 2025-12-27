<x-layouts.app>
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="font-semibold text-xl leading-tight">一覧表示</h2>
    @if(session('message'))
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
        <span class="block sm:inline">{{ session('message') }}</span>
      </div>
    @endif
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