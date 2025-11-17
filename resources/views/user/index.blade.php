   
    <!DOCTYPE html>
<html>
<head>
<title>User Details</title>
<style>
  table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
  }
  th, td {
    padding: 8px;
    text-align: left;
  }
</style>
</head>
<body>

<h2>User Details</h2>

<table>
  <thead>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>      Phone </th>
           
    </tr>
  </thead>
  <tbody>
    @foreach($user as $product)
    <tr>
      <td>{{ $product->uname }}</td>
      <td>{{ $product->uemail }}</td>
      <td>{{ $product->uphone }}</td>
     
    </tr>
    @endforeach
   
  </tbody>
</table>

</body>
</html>