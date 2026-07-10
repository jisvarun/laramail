<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        .submit-loader {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1000;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 14px;
            background: rgba(255, 255, 255, 0.82);
            font-family: Arial, sans-serif;
        }

        .submit-loader.is-visible {
            display: flex;
        }

        .spinner {
            width: 42px;
            height: 42px;
            border: 5px solid #d9d9d9;
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        button:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }
    </style>
</head>

<body>
    <div id="submit-loader" class="submit-loader" role="status" aria-live="polite">
        <div class="spinner"></div>
        <span>Form submit ho raha hai, please wait...</span>
    </div>

    <h1>User Form</h1>
    @if(session('success'))
        <h3>{{session('success')}}</h3>
    @endif
    <form id="user-form" action="{{ route('user-form-submit') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Enter Name"><br><br>

        <input type="email" name="email" placeholder="Enter Email"><br><br>

        <input type="password" name="password" placeholder="Enter password"><br><br>

        <button id="submit-button" type="submit">Submit</button>

    </form>

    <script>
        const form = document.getElementById('user-form');
        const loader = document.getElementById('submit-loader');
        const submitButton = document.getElementById('submit-button');

        form.addEventListener('submit', function () {
            // Native validation fail hone par submit event fire nahi hota.
            loader.classList.add('is-visible');
            submitButton.disabled = true;
            submitButton.textContent = 'Submitting...';
        });
    </script>
</body>

</html>
