<x-layouts.main-layout>
    @guest
        <ul class="display-6">
            <li><a href="{{ route('login') }}">Login</a></li>
        </ul>
    @else
        <ul class="display-6">
            <li><a href="{{ route('onlyAdmins') }}">só admins</a></li>
        </ul>

        <div class="row">
            <div class="col">
                @can('user_is_admin')
                    Admin
                @endcan
                @can('user_is_admin')
                    admin
                @else
                    N é admin
                @endcan
            </div>
        </div>
    @endguest

    @can('user_can_delete')
        Pode deletarr
    @endcan

    @can('user_can_insert')
        Pode insert
    @endcan

</x-layouts.main-layout>
