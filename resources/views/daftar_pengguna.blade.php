<h2>Data Pengguna</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>created_at</th>
        <th>updated_at</th>
    </tr>

    @foreach($pengguna as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->email }}</td>
        <td>{{ $p->password }}</td>
        <td>{{ $p->created_at }}</td>
        <td>{{ $p->updated_at }}</td>
    </tr>
    @endforeach

    <a href="/logout"> Logout</a>
</table>
