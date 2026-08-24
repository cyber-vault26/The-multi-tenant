<!-- Inside login.blade.php -->
<div class="min-h-screen flex items-center justify-center bg-slate-900">
    <form id="login-form" class="bg-white p-8 rounded shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">ERP Login</h2>
        <input type="email" id="email" placeholder="Email" class="w-full p-2 border mb-4 rounded">
        <input type="password" id="password" placeholder="Password" class="w-full p-2 border mb-4 rounded">
        <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded">Sign In</button>
        <p class="mt-4 text-sm text-center">Don't have an organization? <a href="/ui/register" class="text-blue-600">Register</a></p>
    </form>
</div>

<script>
    document.getElementById('login-form').onsubmit = async (e) => {
        e.preventDefault();
        const response = await fetch('/api/v1/login', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            })
        });
        const result = await response.json();
        if(result.access_token) {
            localStorage.setItem('token', result.access_token);
            window.location.href = '/ui/accounting';
        } else {
            alert('Login failed');
        }
    }
</script>