<!DOCTYPE html>


<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
</head>
<style>
    * {
        font-family: 'Nunito';
        font-style: normal;
    }

    body {
        display: flex;
        min-height: 100vh;
        flex-direction: column;
        align-items: center;
        align-content: center;
        justify-content: center;
    }

    .main {
        display: flex;
        flex-direction: column;
        align-items: center;
        align-content: center;
        justify-content: center;
    }

    div.main h1 {
        font-size: 56px;
    }
</style>

<body style="background-color: #F8FAFC;">
    <div class="main">
        <h1>SAT</h1>
        @if(Auth::check())
        <a href={{route('home')}}>Dashboard</a>
        @else
        <a href={{route('login')}}>Login</a>
        @endif
    </div>
</body>

</html>