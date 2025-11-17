



<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>

    <style>

        /* alertbox */
.custom-alert {
    position: fixed;
    top: 30px;
    right: 30px;
    padding: 15px 25px;
    border-radius: 10px;
    color: white;
    font-size: 16px;
    font-weight: bold;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    z-index: 9999;
    opacity: 0;
    animation: fadeInOut 4s ease forwards;
}

.success-alert {
    background-color: #4CAF50;
}

.error-alert {
    background-color: #f44336;
}

@keyframes fadeInOut {
    0%   { opacity: 0; transform: translateY(-20px); }
    10%  { opacity: 1; transform: translateY(0); }
    90%  { opacity: 1; transform: translateY(0); }
    100% { opacity: 0; transform: translateY(-20px); }
}

        .alertify .ajs-header {
    background: #e91e63;
    color: white;
    font-weight: bold;
}

.alertify .ajs-ok {
    background: #d32f2f !important;
    color: white !important;
    padding: 5px 15px;
    border-radius: 6px;
}

.alertify .ajs-cancel {
    background: #777 !important;
    color: white !important;
    padding: 5px 15px;
    border-radius: 6px;
}

        /* Sidebar */
        .sidebar {
            margin: 0;
            padding: 0;
            width: 200px;
            background: #f1f1f1;
            position: fixed;
            height: 100%;
        }

        .sidebar a {
            display: block;
            padding: 15px;
            color: black;
            text-decoration: none;
        }

        .sidebar a.active {
            background: #04AA6D;
            color: white;
        }

        .sidebar a:hover {
            background: #555;
            color: white;
        }

        /* Main content */
        .content {
            margin-left: 200px;
            padding: 20px;
        }

        /* Top navbar */
        .topnav {
            background: #333;
            overflow: hidden;
            padding: 14px 10px;
            color: white;
            text-align: right;
        }

        .topnav a {
            color: white;
            padding: 14px;
            text-decoration: none;
        }

        .topnav a:hover {
            background: #111;
        }
        /* Sidebar Style */
.sidebar .dropdown {
  padding: 0;
}

.dropdown-btn {
  background: none;
  border: none;
  width: 100%;
  text-align: left;
  padding: 16px;
  color: black;
  font-size: 16px;
  cursor: pointer;
  outline: none;
}

.dropdown-btn:hover {
  background-color: #555;
  color: white;
}

.dropdown-content {
  display: none;
  background-color: #dcdcdc;
  padding-left: 20px;
}

.dropdown-content a {
  padding: 10px 16px;
  display: block;
  color: black;
}

.dropdown:hover .dropdown-content {
  display: block;
}


    .admin-title {
        text-align: center;
        margin-top: 20px;
        font-size: 32px;
        color: #333;
        font-weight: bold;
    }

    </style>


<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
</head>

<body>


<div class="Container">
    <h1 class="admin-title">Admin Dashboard</h1>

<div class="sidebar">

    <a class="active" href="{{ url('/dashboard') }}">Dashboard</a>

 
    <div class="dropdown">
        <button class="dropdown-btn">Products ▼</button>
        <div class="dropdown-content">
            <a href="{{ url('/products/create') }}">➕ Add Product</a>
            <a href="{{ url('/products') }}">📋 View Products</a>
        </div>
    </div>

    <a class="active" href="{{ url('/home') }}">Frontend Page</a>

</div>



<div class="topnav">
    <span>Welcome, {{ Auth::user()->name }}</span>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="logout-btn">Logout</button>
</form>
    <!-- <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Logout
    </a> -->

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</div>

<div class="content">
    @yield('content')
</div>


</div>
@if(session('success'))
    <div class="custom-alert success-alert" id="alertBox">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="custom-alert error-alert" id="alertBox">
        {{ session('error') }}
    </div>
@endif


<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

<script>
function confirmDelete(id) {
    alertify.confirm(
        'Delete Product',
        'Are you sure you want to delete this product?',
        function() {
            document.getElementById('delete-form-' + id).submit();
        },
        function() {
            alertify.error('Cancel');
        }
    ).set({ 
        labels: { ok: 'Yes, Delete', cancel: 'No' },
        transition: 'zoom'
    });
}
</script>

</body>
</html>
