<!DOCTYPE html>
<html>
<head>
    <title>User Panel</title>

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

        /* Navbar container */
        .navbar {
            background: #2196F3;
            padding: 14px 20px;
            display: flex;
            gap: 20px;
            align-items: center;
            justify-content: flex-start;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Navbar links */
        .navbar a {
            color: #fff;
            text-decoration: none;
            font-size: 17px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 6px;
            transition: background 0.3s ease;
        }

        .navbar a:hover {
            background: #0b7dda;
        }

        /* Active page highlight (OPTIONAL) */
        .navbar a.active {
            background: #0b7dda;
        }

        /* Page content */
        .content {
            padding: 20px;
        }

        /* Mobile responsive */
        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="nav-left">
        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Admin Dashboard</a>
        <a href="/home" class="{{ request()->is('home') ? 'active' : '' }}">Products</a>
        <a href="/cart" class="{{ request()->is('cart') ? 'active' : '' }}">Cart</a>
        <a href="/orders" class="{{ request()->is('orders') ? 'active' : '' }}">My Orders</a>
    </div>

    <div class="nav-right">
        <form id="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</div>


<div class="content">
    @yield('content')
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
