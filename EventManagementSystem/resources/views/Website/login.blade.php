<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">

<style>
    :root {
        --primary-color: #f82249;
        --secondary-color: #fff;
        --black: #000000;
        --white: #ffffff;
        --gray: #efefef;
        --gray-2: #757575;
    }

    :root {
        --primary-color: #2f3138;
        --secondary-color: #fff;
        --black: #000000;
        --white: #ffffff;
        --gray: #efefef;
        --gray-2: #757575;
    }

    * {
        font-family: 'Poppins', sans-serif;
    }

    html,
    body {
        height: 100vh;
        margin: 0;
        padding: 0;
    }

    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 0;
        background: linear-gradient(135deg, #2f3138 60%, #23242a 100%);
    }

    .container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1;
    }

    .form-wrapper {
        width: 100%;
        max-width: 28rem;
        margin: auto;
    }

    .form {
        padding: 2.5rem 2rem 2rem 2rem;
        background: rgba(47, 49, 56, 0.35);
        border-radius: 1.25rem;
        border: 1.5px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        box-shadow: none;
        position: relative;
        transition: background 0.3s;
    }

    .input-group {
        position: relative;
        width: 100%;
        margin: 1rem 0;
    }

    .input-group i {
        position: absolute;
        top: 50%;
        left: 1rem;
        transform: translateY(-50%);
        font-size: 1.4rem;
        color: var(--gray-2);
    }

    .input-group input {
        width: 100%;
        padding: 0.85rem 2.8rem;
        font-size: 1rem;
        background: rgba(255, 255, 255, 0.18);
        border-radius: 0.7rem;
        border: 1.5px solid rgba(255, 255, 255, 0.25);
        outline: none;
        color: #fff;
        transition: border 0.2s, background 0.2s;
        box-shadow: none;
    }

    .input-group input:focus {
        border: 1.5px solid #f82249;
        background: rgba(255, 255, 255, 0.28);
        color: #fff;
    }

    .input-group i {
        color: #f82249;
        opacity: 0.8;
    }

    .form button {
        cursor: pointer;
        width: 100%;
        padding: 0.7rem 0;
        border-radius: 0.7rem;
        border: none;
        background: linear-gradient(90deg, #f82249 60%, #2f3138 100%);
        color: #fff;
        font-size: 1.15rem;
        font-weight: 600;
        letter-spacing: 1px;
        margin-top: 0.5rem;
        box-shadow: 0 2px 8px 0 rgba(248, 34, 73, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
    }

    .form button:hover {
        background: linear-gradient(90deg, #2f3138 0%, #f82249 100%);
        box-shadow: 0 4px 16px 0 rgba(248, 34, 73, 0.18);
    }

    .form button {
        cursor: pointer;
        width: 100%;
        padding: .6rem 0;
        border-radius: .5rem;
        border: none;
        background-color: var(--primary-color);
        color: var(--white);
        font-size: 1.2rem;
    }

    .form p {
        margin: 1.1rem 0 0.2rem 0;
        font-size: 0.93rem;
        color: #fff;
        text-align: center;
        letter-spacing: 0.2px;
    }

    .form p a {
        color: #f82249;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .form p a:hover {
        color: #fff;
        text-decoration: underline;
    }

    .form p b {
        color: #f82249;
        font-weight: 500;
        letter-spacing: 0.2px;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .text-success {
        color: #28a745 !important;
    }
</style>



<div class="container">
    <div class="form-wrapper">
        @if (Session::has('success'))
            <p class="text-success">{{ Session::get('success') }}</p>
        @endif
        <form action="/loginUser" method="post" class="form">
            @csrf
            @if (Session::has('fail'))
                <p class="text-danger">{{ Session::get('fail') }}</p>
            @endif
            <div class="input-group">
                <i class='bx bxs-user'></i>
                <input type="email" placeholder="Email" name="email" value="{{ old('email') }}">
            </div>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="input-group">
                <i class='bx bxs-lock-alt'></i>
                <input type="password" placeholder="Password" name="password">
            </div>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <button type="submit">Sign in</button>
            <p>
                <b>Forgot password?</b>
            </p>
            <p>
                <span>Don't have an account?</span>
                <a href="{{ route('website.register') }}" class="text-primary">Sign up here</a>
            </p>
        </form>
    </div>
</div>
