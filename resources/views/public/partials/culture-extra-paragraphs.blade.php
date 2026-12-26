@if(count($paragraphs) > 4)
    <div class="cultureContainer">
        @foreach(array_slice($paragraphs, 4) as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>
@endif
