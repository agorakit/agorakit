 <div class="dropdown" up-layer="root">
     <a aria-expanded="false" aria-haspopup="true" class="btn" data-bs-toggle="dropdown" id="dropdownMenuButton"
         type="button">
         <i class="fas fa-ellipsis-h"></i>
     </a>
     <div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-end">

         @can('update', $calendarevent)
             <a class="dropdown-item"
                 href="{{ route('groups.calendarevents.edit', [$calendarevent->group, $calendarevent]) }}" up-layer="root">
                 <i class="fa fa-pencil me-2"></i>
                 {{ trans('Edit') }}
             </a>
         @endcan

         @can('create-calendarevent', $calendarevent->group)
             <a class="dropdown-item"
                 href="{{ route('groups.calendarevents.create', [$calendarevent->group]) }}?duplicate={{ $calendarevent->id }}"
                 up-layer="root">
                 <i class="far fa-copy me-2"></i>
                 {{ trans('Duplicate') }}
             </a>
         @endcan

         @can('delete', $calendarevent)
             <a class="dropdown-item"
                 href="{{ route('groups.calendarevents.deleteconfirm', [$calendarevent->group, $calendarevent]) }}"
                 up-layer="new">
                 <i class="fa fa-trash me-2"></i>
                 {{ trans('Delete') }}
             </a>
         @endcan

         @auth
             <a class="dropdown-item"
                 href="{{ route('groups.calendarevents.history', [$calendarevent->group, $calendarevent]) }}"
                 up-layer="root"><i class="fa fa-history me-2"></i>
                 {{ trans('Show history') }}</a>
         @endauth

     </div>
 </div>
