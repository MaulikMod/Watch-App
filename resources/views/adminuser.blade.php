@include('adminheader')
<div class="pc-container mt-3">

<table class="table mt-3">

    <thead>
        <th>Sr No.</th>
        <th>Username</th>
        <th>email</th>
        <th>Fullname</th>
        <th>Mobile No</th>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->index + 1 }}</td>
                <td>{{ $item->username }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->fullname }}</td>
                <td>{{ $item->mobileno }}</td>
            </tr>
        @endforeach     
    </tbody>
</table>
</div>
@include('adminfooter')