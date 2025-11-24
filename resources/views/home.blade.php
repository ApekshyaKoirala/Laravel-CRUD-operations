<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
@auth 
<p>logged in</p>
<form action="/logout" method="POST">
    @csrf
<button type="submit">Log out</button>
</form>
 <div style="padding:20px; border:3px solid black">
    <h2>Create  New Post</h2>
    <form action="/create-post" method="POST">
    @csrf
     <input type="text" name="title" placeholder="post title">
     <textarea name="body" placeholder="body content..."></textarea>
     <button>Save Post</button>
</form>
 </div>


<div style="padding:20px; border:3px solid black">
    <h2>All Posts</h2>
    @foreach($posts as $post)
        <div style="background-color: gray; padding:10px; margin:10px">
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->body }}</p>
            <p><a href="/edit-post/{{ $post->id }}">Edit</a></p>
            <form action="/delete-post/{{ $post->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @endforeach
</div>


@else
  <div style="padding:20px; border:3px solid black">
        <h2>Register</h2>

        <form action="/register" method="POST">
            @csrf
            <input name="name" type="text" placeholder="Enter your name">
            <input name="email" type="email" placeholder="Enter email">
            <input name="password" type="password" placeholder="Password">
            <button>Register</button>
        </form>
    </div>
    <div style="padding:20px; border:3px solid black">
        <h2>Login</h2>
        <form action="/login" method="POST">
        @csrf
        <input name="loginname" type="text" placeholder="name">
        <input name="loginpassword" type="password" placeholder="password">
        <button>Log in</button>
    </form>
    </div>

@endauth

  


</body>
</html>
