<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #1a1d23, #2c2f36);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        
        .glassmorphic {
            background-color: #1a1d23;
            background-image: linear-gradient(180deg, #1a1d23 8px, #2c2f36 8px, #2c2f36 12px, #1a1d23 12px);
            background-size: 20px 20px;
            background-position: 0 0;
            background-repeat: repeat;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #1a1d23;
            background-image: linear-gradient(180deg, #1a1d23 8px, #2c2f36 8px, #2c2f36 12px, #1a1d23 12px);
            background-size: 20px 20px;
            background-position: 0 0;
            background-repeat: repeat;
            border-radius: 10px;
            filter: blur(10px);
            z-index: -1;
        }
        
        .glassmorphic::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #1a1d23;
            background-image: linear-gradient(180deg, #1a1d23 8px, #2c2f36 8px, #2c2f36 12px, #1a1d23 12px);
            background-size: 20px 20px;
            background-position: 0 0;
            background-repeat: repeat;
            border-radius: 10px;
            filter: blur(20px);
            z-index: -2;
        }
    </style>
</head>
<body>
    <div class="h-screen flex justify-center items-center">
        <div class="glassmorphic w-96 p-10">
            <h2 class="text-3xl text-slate-900 font-bold mb-4">Login</h2>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-slate-900 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-slate-900 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Password">
                </div>
                <button type="submit" class="w-full p-2 text-sm text-indigo-500 bg-indigo-500 hover:bg-indigo-700 rounded-lg">Login</button>
            </form>
            <p class="text-sm text-slate-900 mt-4">Don't have an account? <a href="register.php" class="text-indigo-500 hover:text-indigo-700">Register</a></p>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    alert('Login successful!');
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });
    </script>
</body>
</html>