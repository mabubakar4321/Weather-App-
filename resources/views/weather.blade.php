<!DOCTYPE html>
<html>
<head>
    <title>Weather App - Laravel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #6dd5ed, #2193b0);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .weather-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            max-width: 600px;
            width: 100%;
        }
        .weather-header {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2193b0;
        }
        .form-control {
            border-radius: 30px 0 0 30px;
            padding: 12px 20px;
            font-size: 1rem;
        }
        .btn-primary {
            border-radius: 0 30px 30px 0;
            padding: 12px 25px;
            font-weight: 600;
            background: #2193b0;
            border: none;
        }
        .btn-primary:hover {
            background: #176f86;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .temp {
            font-size: 3rem;
            font-weight: 700;
            color: #2193b0;
        }
        .description {
            font-size: 1.2rem;
            text-transform: capitalize;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="weather-container text-center">
        <h1 class="weather-header">🌤️ Laravel Weather App</h1>

        <form method="POST" action="{{ route('weather.get') }}" class="mt-4">
            @csrf
            <div class="input-group mb-3 shadow-sm">
                <input type="text" name="city" class="form-control" placeholder="Enter city name" required>
                <button class="btn btn-primary" type="submit">Get Weather</button>
            </div>
        </form>

        @if(isset($weather))
            <div class="card mt-4 p-4">
                <div class="card-body text-center">
                    <h3 class="fw-bold">{{ $weather['name'] }} ({{ $weather['sys']['country'] }})</h3>
                    <div class="temp">{{ $weather['main']['temp'] }} °C</div>
                    <p class="description">{{ $weather['weather'][0]['description'] }}</p>
                </div>
            </div>
        @endif

        @if(isset($error))
            <div class="alert alert-danger mt-4 shadow-sm">
                {{ $error }}
            </div>
        @endif
    </div>
</div>

</body>
</html>
