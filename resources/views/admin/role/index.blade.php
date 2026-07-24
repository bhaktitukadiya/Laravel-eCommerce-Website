@can('role.create')

    <a href="{{ route('roles.create') }}"
       class="btn btn-primary">

        Add Role

    </a>

@endcan

@can('role.delete')

    <form method="POST">

        ...

    </form>

@endcan
