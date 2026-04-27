<h2>Contact Messages</h2>

@foreach($messages as $msg)
    <div style="padding:15px; background:#141414; margin-bottom:10px; color:white;">
        <b>{{ $msg->name }}</b> ({{ $msg->email }})
        <p>{{ $msg->subject }}</p>
        <p>{{ $msg->message }}</p>
    </div>
@endforeach
