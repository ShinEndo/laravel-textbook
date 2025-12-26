@props(['messages'])
@if(!empty($messages))
<ul class="text-red-500 text-sm space-y-1 mb-2">
    @foreach($messages as $message)
        <li>{{ $message }}</li>
    @endforeach
</ul>
@endif