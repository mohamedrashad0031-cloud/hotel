<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guest Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #f4f6f8;
            display: flex;
            height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background-color: #1e293b;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 10px;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: #334155;
        }

        /* Main Content */
        .main {
            flex: 1;
            padding: 30px;
        }

        .header {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 5px;
        }

        .header p {
            color: #555;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #1e293b;
        }

        .card p {
            color: #555;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .card button {
            padding: 10px 15px;
            border: none;
            background-color: #2563eb;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .card button:hover {
            background-color: #1d4ed8;
        }

        /* Footer */
        footer {
            margin-top: 40px;
            text-align: center;
            color: #777;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Guest Panel</h2>
        <a href="#">Dashboard</a>
        <a href="#">View Products</a>
        <a href="#">About Us</a>
        <a href="#">Contact</a>
        <a href="#">Login</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="header">
            <h1>Welcome, Guest 👋</h1>
            <p>You are viewing the system as a guest. Limited access enabled.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Browse Products</h3>
                <p>View available products without logging in.</p>
                <button>View</button>
            </div>

            <div class="card">
                <h3>About Website</h3>
                <p>Learn more about our platform and services.</p>
                <button>Read More</button>
            </div>

            <div class="card">
                <h3>Contact Us</h3>
                <p>Have questions? Reach out to us easily.</p>
                <button>Contact</button>
            </div>
        </div>

        <footer>
            © 2026 Guest Dashboard | HTML & CSS Only
        </footer>
    </div>

</body>
</html>
