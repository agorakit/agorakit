  <details>
      <summary aria-haspopup="menu"> <i class="fas fa-server d-inline d-sm-none"></i> </i>{{ trans('Server administration') }}
      </summary>
      <ul role="menu">

          <li>

              <a class="dropdown-item" href="{{ url('/admin/settings') }}">
                  <i class="fa fa-cog me-2"></i> {{ trans('Settings') }}
              </a>
          </li>
          <li>
              <a class="dropdown-item" href="{{ url('/admin/user') }}">
                  <i class="fa fa-users me-2"></i> {{ trans('Users') }}
              </a>
          </li>
          <li>
              <a class="dropdown-item" href="{{ url('/admin/groupadmins') }}">
                  <i class="fa fa-users me-2"></i> {{ trans('Group admins') }}
              </a>
          </li>
          <li>
              <a class="dropdown-item" href="{{ url('/admin/undo') }}">
                  <i class="fa fa-trash me-2"></i> {{ trans('Recover deleted content') }}
              </a>
          </li>
          <li>
              <a class="dropdown-item" href="{{ route('admin.insights') }}" up-follow="false">
                  <i class="fa fa-line-chart me-2"></i> {{ trans('Insights') }}
              </a>
          </li>
          <li>
              <a class="dropdown-item" href="{{ url('/admin/logs') }}" up-follow="false">
                  <i class="fa fa-keyboard-o me-2"></i> {{ trans('Logs') }}
              </a>
          </li>
      </ul>
  </details>
