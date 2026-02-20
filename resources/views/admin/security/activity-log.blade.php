<h1>Activity Log Admin</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>User</th>
        <th>Activity</th>
        <th>IP</th>
        <th>Waktu</th>
    </tr>

    @foreach($logs as $log)
        <tr>
            <td>{{ $log->user->name }}</td>
            <td>{{ $log->activity }}</td>
            <td>{{ $log->ip_address }}</td>
            <td>{{ $log->created_at }}</td>
        </tr>
    @endforeach
</table>

{{ $logs->links() }}
