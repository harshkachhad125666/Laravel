<html>
<body>

<h2>Student Details</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>City</th>
</tr>

@for($i=1; $i<=5; $i++)
<tr bgcolor="{{ $i%2==0 ? 'yellow' : 'lightpink' }}">
    <td>{{ $i }}</td>
    <td>Student {{ $i }}</td>
    <td>Rajkot</td>
</tr>
@endfor

</table>

</body>
</html>