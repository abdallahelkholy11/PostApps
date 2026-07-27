@foreach($Posts as $post)

    <h2>{{ $post->title }}</h2>

    <p>{{ $post->Description }}</p>

@endforeach
