<div class="table-responsive">
    <table class="table" id="cclasses-table">
        <thead>
        <tr>
            <th>Class Name</th>
        <th>Class Code</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($cclasses as $cclass)
            <tr>
                <td>{{ $cclass->class_name }}</td>
            <td>{{ $cclass->class_code }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['cclasses.destroy', $cclass->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('cclasses.show', [$cclass->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('cclasses.edit', [$cclass->id]) }}"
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
