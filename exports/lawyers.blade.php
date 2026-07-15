<table >
    <thead>
        <tr>
            <th colspan="4"><strong>Pending Lawyers</strong></th>
        </tr>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
    @foreach($type as $t)
        @if($t->status=='Pending')
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->name }}</td>
            <td>{{ $t->email }}</td>
            <td>{{ $t->status }}</td>
        </tr>
        @endif
    @endforeach
    </tbody>
</table>

<br><br>

<table >
    <thead>
        <tr>
            <th colspan="4"><strong>Approved Lawyers</strong></th>
        </tr>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
    @foreach($type as $t)
        @if($t->status=='Approved')
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->name }}</td>
            <td>{{ $t->email }}</td>
            <td>{{ $t->status }}</td>
        </tr>
        @endif
    @endforeach
    </tbody>
</table>

<table >
    <thead>
        <tr>
            <th colspan="4"><strong>Rejected Lawyers</strong></th>
        </tr>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
    @foreach($type as $t)
        @if($t->status=='Rejected')
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->name }}</td>
            <td>{{ $t->email }}</td>
            <td>{{ $t->status }}</td>
        </tr>
        @endif
    @endforeach
    </tbody>
</table>