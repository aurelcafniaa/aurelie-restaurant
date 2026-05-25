<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurélie Restaurant</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

    <div class="sidebar">

        <h2>Aurélie Restaurant</h2>

        <a
            href="/"
            class="{{ request()->is('/') ? 'active' : '' }}"
        >
            Dashboard
        </a>

        <a
            href="/menus"
            class="{{ request()->is('menus*') ? 'active' : '' }}"
        >
            Menu
        </a>

        <a
            href="/customers"
            class="{{ request()->is('customers*') ? 'active' : '' }}"
        >
            Customers
        </a>

        <a
            href="/kokis"
            class="{{ request()->is('kokis*') ? 'active' : '' }}"
        >
            Koki
        </a>

        <a
            href="/orders"
            class="{{ request()->is('orders*') ? 'active' : '' }}"
        >
            Orders
        </a>
        <a
            href="/tables"
            class="{{ request()->is('tables*') ? 'active' : '' }}"
        >
            Tables
        </a>
    </div>

    <div class="main-content">

        <div class="navbar">

            <div class="navbar-flex">

                <h1>Restaurant Management</h1>

                <div id="clock"></div>

            </div>

        </div>

        @if(session('success'))

        <div
            class="toast-success"
            id="toast"
        >

            <span>
                {{ session('success') }}
            </span>

            <button onclick="closeToast()">
                ✖
            </button>

        </div>

        @endif

        @yield('content')

    </div>

    <!-- JAVASCRIPT -->

    <script>

        // CLOSE TOAST

        function closeToast()
        {
            const toast =
                document.getElementById('toast');

            if(toast)
            {
                toast.style.display = 'none';
            }
        }

        // AUTO HIDE TOAST

        setTimeout(() => {

            const toast =
                document.getElementById('toast');

            if(toast)
            {
                toast.style.opacity = '0';

                setTimeout(() => {

                    toast.style.display = 'none';

                }, 500);
            }

        }, 3000);

        // LIVE CLOCK

        function updateClock()
        {
            const now = new Date();

            const time =
                now.toLocaleTimeString();

            const date =
                now.toLocaleDateString();

            document.getElementById('clock')
                .innerHTML =
                `
                    <b>${time}</b>
                    <br>
                    <small>${date}</small>
                `;
        }

        setInterval(updateClock, 1000);

        updateClock();

        // LOADING BUTTON

        document
        .querySelectorAll('form')
        .forEach(form => {

            form.addEventListener('submit', () => {

                const btn =
                    form.querySelector('button');

                if(btn)
                {
                    btn.innerHTML =
                        'Loading...';

                    btn.classList.add('loading');
                }

            });

        });

    </script>

</body>
</html>