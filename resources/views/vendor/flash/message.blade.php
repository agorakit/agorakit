@foreach ((array) session('flash_notification') as $message)
        <div class="alert alert theme-primary" role="alert">
                {!! $message['message'] !!}
        </div>
@endforeach

{{ session()->forget('flash_notification') }}
