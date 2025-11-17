   @extends('layouts')
   @section('content')
    <!DOCTYPE html>
<html>
<head>
<title>Bill Setup Details</title>
<style>
  table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
  }
  th, td {
    padding: 8px;
    text-align: left;
  }
  .popup-overlay {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
  justify-content: center;
  align-items: center;
}

.popup-content {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  width: 80%; /* Adjust as needed */
  max-width: 600px;
  box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
  border-radius: 5px;
}

.payment-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}

.payment-table th, .payment-table td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}

.payment-table th {
  background-color: #f2f2f2;
}
</style>
</head>
<body>

<h2>Bill Setup</h2>

<table>
  <thead>
    <tr>
      <th>Bill No</th>
      <th>Bill Amount</th>
      <th>Paid Amount</th>
            <th>Payment Status</th>
            <th>Payment Process</th>
    </tr>
  </thead>
  <tbody>
    @foreach($bills as $product)
    <tr>
      <td>{{ $product->bill_no }}</td>
      <td>{{ $product->bill_amount }}</td>
      <td>{{ $product->paid_amount }}</td>
       <td>{{ $product->payment_status }}</td>
       
        <td><button id="button{{ $loop->iteration }}" type="button" onclick="openPaymentPopup()">Payment Process</button></td>
       {{-- <button type="button" onclick="openPaymentPopup()">Payment Process</button> --}}
    </tr>
    @endforeach
   
  </tbody>
</table>

</body>
</html>



<script>

function openPaymentPopup(buttonid) {
   

  alert("Payment Amount: {{ $product->bill_amount }}, Payment Date: {{ $product->created_at }}");
}
</script>




@endsection