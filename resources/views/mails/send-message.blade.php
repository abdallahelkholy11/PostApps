<x-mail::message>
# Introduction

 <h1>Name is : {{ $data['name'] }}</h1>
<h2>email is : {{ $data['email'] }}</h2>
<h3>phone is : {{ $data['phone'] }}</h3>
<h4>message is : <br> [ {{ $data['message']}} ] </h4>

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
