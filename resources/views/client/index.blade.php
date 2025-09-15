<h1>Our Blog</h1>

@foreach($posts as $post)
    <article style="margin-bottom:20px; border-bottom:1px solid #ccc; padding:10px;">
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->content }}</p>
    </article>
@endforeach
