@if($errors->any())
    <div class="alert alert-danger mx-auto" style="max-width: 500px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif