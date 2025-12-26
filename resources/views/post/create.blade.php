<x-layouts.app>
  <div class="max-w7xl mx-auto px-6">
    <h2 class="font-semibold text-xl text-gray-600 leading-tight">フォーム</h2>
    <form>
      <div class="mt-8">
        <div class="w-full flex flex-col">
          <label class="mb-2 font-bold text-lg text-gray-900" for="title">タイトル</label>
          <input class="border border-gray-300 p-3 rounded-lg mb-4" type="text" name="title" id="title" />  
        </div>
        <div class="w-full flex flex-col">
          <label class="mb-2 font-bold text-lg text-gray-900" for="body">本文</label>
          <textarea class="border border-gray-300 p-3 rounded-lg mb-4" name="body" id="body" rows="5"></textarea>
        </div>
        <flux:button type="submit" variant="primary" class="bg-blue-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">送信する</flux:button>
      </div>
    </form>
  </div>
</x-layouts.app>