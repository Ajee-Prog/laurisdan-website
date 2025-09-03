<div class="table-responsive">
    <table class="table" id="falculties-table">
        <thead>
        <tr>
            <th>Faculty Name</th>
        <th>Faculty Code</th>
        <th>Faculty Description</th>
        <th>Faculty Status</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($falculties as $falculty)
            <tr>
                <td>{{ $falculty->faculty_name }}</td>
            <td>{{ $falculty->faculty_code }}</td>
            <td>{{ $falculty->faculty_description }}</td>
            <td>{{ $falculty->faculty_status }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['falculties.destroy', $falculty->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('falculties.show', [$falculty->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('falculties.edit', [$falculty->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-edit"></i>
                        </a>
                        {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger btn-xs', 'onclick' => "return confirm('Are you sure?')"]) !!}
                    </div>
                    {!! Form::close() !!}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
