<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Title</th>
            <th>Description</th>
            <th>Writer</th>
            <th>Tags</th>
        </tr>
    </thead>

    <tbody>
        @foreach($posts as $post)
        <tr>
            <td>{{ $post->id }}</td>
            <td>{{ $post->title }}</td>
            <td>{{ $post->Description }}</td>
            <td>{{ $post->user->name }}</td>
            <td>
                @foreach ($post->tags as $tag)
                {{ $tag->name }}
                @endforeach
            </td>

            <td>{{ $post->created_at }}</td>

        </tr>
        @endforeach
    </tbody>
</table>