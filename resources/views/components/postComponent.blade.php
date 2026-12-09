@props(['post'])
<div class='card mb-3 postCom'>
    <div class='card-header post-header text-dark'>
        <div class="post-profile-info">
            <div class="profil-info">
                <img src="{{asset('images/user-placeholder.png')}}" alt="" width="40px" height="40px" >
                <strong>User name</strong>
            </div>
            <span><i class="bi bi-three-dots"></i></span>
            <span><i class="bi bi-x"></i></span>
        </div>
        <div class="title">
            <p class='card-title'>{{ $post->title }}</p>
        </div>
    </div>
    <div class="card-body">
        <p class='card-text'>{{ $post->content }}</p>
    </div>
    <div class="card-footer">
        <button class="btn">
            <i class="bi bi-hand-thumbs-up"></i>
            <i class="bi bi-hand-thumbs-up-fill"></i> 0
        </button>
        <button class="btn ">
            <i class="bi bi-chat"></i> 0
        </button>
    </div>
</div>