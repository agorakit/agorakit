@auth
    @if (Auth::user()->getPreference('calendar', 'grid') == 'grid')
        <div class="btn-group" role="group">
            <a  href="?set_preference=calendar&value=grid" class="btn-solid theme-primary"><i class="fa fa-calendar me-2"></i> {{trans('Grid')}}</a>
            <a  href="?set_preference=calendar&value=list" class="btn-outline theme-primary"><i class="fa fa-list me-2"></i> {{trans('List')}}</a>
        </div>
    @else
        <div class="btn-group" role="group">
            <a  href="?set_preference=calendar&value=grid" class="btn-outline theme-primary"><i class="fa fa-calendar me-2"></i> {{trans('Grid')}}</a>
            <a  href="?set_preference=calendar&value=list" class="btn-solid theme-primary"><i class="fa fa-list me-2"></i> {{trans('List')}}</a>
        </div>

    @endif
@endauth
