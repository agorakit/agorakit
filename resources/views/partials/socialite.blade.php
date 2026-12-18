@if (null !== env('GITHUB_ID'))
    <a  href="{{ url('/auth/github') }}" class="btn-sm btn-github btn-solid theme-primary"><i class="fa fa-github"></i> Github</a>
@endif
@if (null !== env('TWITTER_ID'))
    <a  href="{{ url('/auth/twitter') }}" class="btn-sm btn-twitter btn-solid theme-primary"><i class="fa fa-twitter"></i> Twitter</a>
@endif
@if (null !== env('GOOGLE_ID'))
    <a  href="{{ url('/auth/google') }}" class="btn-sm btn-google btn-solid theme-primary"><i class="fa fa-google"></i> Google</a>
@endif
@if (null !== env('FACEBOOK_ID'))
    <a  href="{{ url('/auth/facebook') }}" class="btn-sm btn-facebook btn-solid theme-primary"><i class="fa fa-facebook"></i> Facebook</a>
@endif
