<h1>Create New Post</h1>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Enter Title"><br><br>
    <textarea name="content" placeholder="Enter Content"></textarea><br><br>
    <button type="submit">Save</button>
</form>
